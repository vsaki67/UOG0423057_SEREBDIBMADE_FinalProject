<?php
// app/Http/Controllers/WishlistController.php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wishlist = Wishlist::with(['items.product.artisan'])
            ->where('user_id', $user->id)
            ->first();

        return view('wishlist', [
            'wishlistItems' => $wishlist ? $wishlist->items : []
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $user = Auth::user();
        
        // Get or create wishlist for user
        $wishlist = Wishlist::firstOrCreate(['user_id' => $user->id]);
        
        // Check if product already in wishlist
        if (!$wishlist->items()->where('product_id', $request->product_id)->exists()) {
            $wishlist->items()->create(['product_id' => $request->product_id]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy($productId)
    {
        $user = Auth::user();
        $wishlist = Wishlist::where('user_id', $user->id)->first();

        if ($wishlist) {
            $wishlist->items()->where('product_id', $productId)->delete();
            
            // Delete wishlist if empty
            if ($wishlist->items()->count() === 0) {
                $wishlist->delete();
            }
        }

        return response()->json(['success' => true]);
    }
}