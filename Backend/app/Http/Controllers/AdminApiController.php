<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminApiController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return response()->json(['message' => 'بيانات الدخول غير صحيحة.'], 422);
        }

        $request->session()->regenerate();
        $user = Auth::guard('web')->user();

        if (!in_array($user->role, ['owner', 'admin', 'editor'], true)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            return response()->json(['message' => 'ليس لديك صلاحية دخول لوحة التحكم.'], 403);
        }

        return response()->json(['user' => $this->safeUser($user)]);
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $this->safeUser($request->user())]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'تم تسجيل الخروج.']);
    }

    public function dashboard()
    {
        $now = now();
        $months = collect(range(0, 5))->map(fn ($i) => $now->copy()->subMonths(5 - $i));
        $monthly = Order::query()
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month_key, SUM(total_price) as total')
            ->where('created_at', '>=', $months->first()->copy()->startOfMonth())
            ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
            ->pluck('total', 'month_key');

        return response()->json([
            'stats' => [
                'revenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total_price'),
                'orders' => Order::count(),
                'products' => Product::count(),
                'customers' => Customer::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'low_stock' => Product::where('stock', '<=', 10)->count(),
            ],
            'revenue' => $months->map(fn ($month) => [
                'label' => $month->format('M'),
                'value' => (float) ($monthly->get($month->format('Y-m')) ?? 0),
            ])->values(),
            'latest_orders' => Order::with(['customer:id,name,email', 'product:id,name'])
                ->latest()->take(6)->get(),
            'low_stock_products' => Product::where('stock', '<=', 10)->orderBy('stock')->take(6)->get(),
            'top_products' => Product::orderByDesc('count')->take(5)->get(['id', 'name', 'count', 'price']),
        ]);
    }

    public function index(Request $request, string $resource)
    {
        $search = trim((string) $request->query('search', ''));
        $query = match ($resource) {
            'products' => Product::query(),
            'orders' => Order::with(['customer:id,name,email', 'product:id,name']),
            'customers' => Customer::query(),
            'users' => User::query(),
            'offers' => Offer::with('product:id,name,price'),
            'reviews' => Review::with('product:id,name'),
            'inventory' => Product::query()->select(['id', 'name', 'stock', 'count', 'category']),
            'analytics' => Product::query(),
            default => null,
        };

        abort_if(!$query, 404, 'Unknown resource.');

        if ($search !== '') {
            $query->where(function ($q) use ($search, $resource) {
                $q->where('id', 'like', "%{$search}%");
                if (in_array($resource, ['products', 'customers', 'users', 'inventory'], true)) {
                    $q->orWhere('name', 'like', "%{$search}%");
                }
                if ($resource === 'orders') {
                    $q->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"))
                      ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$search}%"));
                }
                if ($resource === 'reviews') {
                    $q->orWhere('customer_name', 'like', "%{$search}%")
                      ->orWhere('comment', 'like', "%{$search}%");
                }
            });
        }

        if ($resource === 'orders' && $request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($resource === 'reviews' && $request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($resource === 'analytics') {
            return response()->json([
                'products' => Product::count(),
                'users' => User::count(),
                'customers' => Customer::count(),
                'orders' => Order::count(),
                'revenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total_price'),
                'top_products' => Product::orderByDesc('count')->take(5)->get(),
                'low_stock' => Product::where('stock', '<=', 10)->orderBy('stock')->take(10)->get(),
            ]);
        }

        return response()->json($query->latest()->paginate(20));
    }

    public function store(Request $request, string $resource)
    {
        $data = match ($resource) {
            'products' => $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'company' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'price' => ['required', 'numeric', 'min:0'],
                'stock' => ['required', 'integer', 'min:0'],
                'count' => ['nullable', 'integer', 'min:0'],
                'img' => ['required', 'array', 'min:1'],
                'img.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            ]),
            'customers' => $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:customer,email'],
                'phone' => ['nullable', 'string', 'max:40'],
                'address' => ['nullable', 'string', 'max:500'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', Rule::in(['admin', 'user'])],
            ]),
            'users' => $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:user,email'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', Rule::in(['owner', 'admin', 'editor'])],
            ]),
            'orders' => $request->validate([
                'customer_id' => ['required', 'exists:customer,id'],
                'product_id' => ['required', 'exists:products,id'],
                'quantity' => ['required', 'integer', 'min:1'],
                'status' => ['required', Rule::in(['pending', 'processing', 'completed', 'cancelled'])],
            ]),
            'offers' => $request->validate([
                'product_id' => ['required', 'exists:products,id'],
                'discount' => ['required', 'numeric', 'min:0.01', 'max:100'],
                'start_date' => ['required', 'date'],
                'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            ]),
            default => null,
        };
        abort_if(!$data, 404, 'This resource cannot be created here.');

        if ($resource === 'products') {
            $paths = [];
            if (!is_dir(public_path('uploads/products'))) mkdir(public_path('uploads/products'), 0755, true);
            foreach ($request->file('img', []) as $file) {
                $paths[] = $this->uploadProductImage($file);
            }
            $data['img'] = json_encode($paths);
            $data['count'] = $data['count'] ?? 0;
            $record = Product::create($data);
        } elseif ($resource === 'customers') {
            $data['password'] = Hash::make($data['password']);
            $record = Customer::create($data);
        } elseif ($resource === 'users') {
            $data['password'] = Hash::make($data['password']);
            $record = new User($data);
            $record->img = null;
            $record->save();
        } elseif ($resource === 'orders') {
            $product = Product::findOrFail($data['product_id']);
            Customer::findOrFail($data['customer_id']);
            $record = Order::create($data + ['total_price' => $product->price * $data['quantity']]);
        } else {
            $product = Product::findOrFail($data['product_id']);
            $data['old_price'] = $product->price;
            $data['new_price'] = round($product->price * (1 - $data['discount'] / 100), 2);
            $data['status'] = now()->between($data['start_date'], $data['end_date']) ? 'active' : 'inactive';
            $record = Offer::create($data);
        }

        return response()->json(['message' => 'Created successfully.', 'data' => $record], 201);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $record = match ($resource) {
            'products' => Product::findOrFail($id),
            'customers' => Customer::findOrFail($id),
            'users' => User::findOrFail($id),
            'offers' => Offer::findOrFail($id),
            'orders' => Order::findOrFail($id),
            default => null,
        };
        abort_if(!$record, 404, 'This resource cannot be updated here.');

        if ($resource === 'products') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'company' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'price' => ['required', 'numeric', 'min:0'],
                'stock' => ['required', 'integer', 'min:0'],
                'count' => ['nullable', 'integer', 'min:0'],
                'img' => ['nullable', 'array'],
                'img.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            ]);
            if ($request->hasFile('img')) {
                $paths = [];
                foreach ($request->file('img') as $file) $paths[] = $this->uploadProductImage($file);
                $data['img'] = json_encode($paths);
            } else {
                unset($data['img']);
            }
            $record->update($data);
        } elseif ($resource === 'orders') {
            $data = $request->validate([
                'customer_id' => ['required', 'exists:customer,id'],
                'product_id' => ['required', 'exists:products,id'],
                'quantity' => ['required', 'integer', 'min:1'],
                'status' => ['required', Rule::in(['pending', 'processing', 'completed', 'cancelled'])],
            ]);
            $product = Product::findOrFail($data['product_id']);
            $record->update($data + ['total_price' => $product->price * $data['quantity']]);
        } elseif ($resource === 'customers') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', Rule::unique('customer', 'email')->ignore($id)],
                'phone' => ['nullable', 'string', 'max:40'],
                'address' => ['nullable', 'string', 'max:500'],
                'role' => ['required', Rule::in(['admin', 'user'])],
                'password' => ['nullable', 'string', 'min:8'],
            ]);
            if (!empty($data['password'])) $data['password'] = Hash::make($data['password']);
            else unset($data['password']);
            $record->update($data);
        } elseif ($resource === 'users') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', Rule::unique('user', 'email')->ignore($id)],
                'role' => ['required', Rule::in(['owner', 'admin', 'editor'])],
                'password' => ['nullable', 'string', 'min:8'],
            ]);
            if (!empty($data['password'])) $data['password'] = Hash::make($data['password']);
            else unset($data['password']);
            $record->update($data);
        } else {
            $data = $request->validate([
                'product_id' => ['required', 'exists:products,id'],
                'discount' => ['required', 'numeric', 'min:0.01', 'max:100'],
                'start_date' => ['required', 'date'],
                'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            ]);
            $product = Product::findOrFail($data['product_id']);
            $data['old_price'] = $product->price;
            $data['new_price'] = round($product->price * (1 - $data['discount'] / 100), 2);
            $data['status'] = now()->between($data['start_date'], $data['end_date']) ? 'active' : 'inactive';
            $record->update($data);
        }

        return response()->json(['message' => 'Updated successfully.', 'data' => $record->fresh()]);
    }

    public function destroy(string $resource, int $id)
    {
        $record = match ($resource) {
            'products' => Product::findOrFail($id),
            'orders' => Order::findOrFail($id),
            'customers' => Customer::findOrFail($id),
            'users' => User::findOrFail($id),
            'offers' => Offer::findOrFail($id),
            'reviews' => Review::findOrFail($id),
            default => null,
        };
        abort_if(!$record, 404, 'This resource cannot be deleted here.');
        if ($resource === 'users' && (int) Auth::id() === $id) {
            return response()->json(['message' => 'لا يمكنك حذف حسابك الحالي.'], 422);
        }
        $record->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    public function updateStatus(Request $request, string $resource, int $id)
    {
        if ($resource === 'orders') {
            $data = $request->validate(['status' => ['required', Rule::in(['pending', 'processing', 'completed', 'cancelled'])]]);
            $record = Order::findOrFail($id);
        } elseif ($resource === 'reviews') {
            $data = $request->validate(['status' => ['required', Rule::in(['approved', 'pending', 'rejected'])]]);
            $record = Review::findOrFail($id);
        } else {
            abort(404);
        }
        $record->update($data);
        return response()->json(['message' => 'Status updated.', 'data' => $record->fresh()]);
    }

    private function uploadProductImage($file): string
    {
        $cloud = env('CLOUDINARY_CLOUD_NAME');
        $key = env('CLOUDINARY_API_KEY');
        $secret = env('CLOUDINARY_API_SECRET');

        if ($cloud && $key && $secret && function_exists('curl_init')) {
            $timestamp = time();
            $signature = sha1("folder=modern-commerce/products&timestamp={$timestamp}{$secret}");
            $handle = curl_init("https://api.cloudinary.com/v1_1/{$cloud}/image/upload");
            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POSTFIELDS => [
                    'file' => new \CURLFile($file->getRealPath(), $file->getMimeType(), $file->getClientOriginalName()),
                    'api_key' => $key,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                    'folder' => 'modern-commerce/products',
                ],
                CURLOPT_TIMEOUT => 45,
            ]);
            $response = curl_exec($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
            $curlError = curl_error($handle);
            curl_close($handle);

            if ($response === false || $status < 200 || $status >= 300) {
                throw new \RuntimeException('Image upload failed: ' . ($curlError ?: 'Cloudinary rejected the upload.'));
            }
            $payload = json_decode($response, true);
            if (empty($payload['secure_url'])) {
                throw new \RuntimeException('Image upload failed: Cloudinary returned no image URL.');
            }
            return $payload['secure_url'];
        }

        $directory = public_path('uploads/products');
        if (!is_dir($directory)) mkdir($directory, 0755, true);
        $name = 'product_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $name);
        return $name;
    }

    private function safeUser(?User $user): ?array
    {
        if (!$user) return null;
        return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role, 'img' => $user->img];
    }
}
