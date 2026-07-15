<?php

use App\Models\Product;

if (!function_exists('cart_items')) {
    function cart_items(): array
    {
        $cart = session('cart', []);
        $items = [];
        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $product->price * $qty,
                ];
            }
        }
        return $items;
    }
}

if (!function_exists('cart_count')) {
    function cart_count(): int
    {
        return (int) collect(session('cart', []))->sum();
    }
}

if (!function_exists('cart_total')) {
    function cart_total(): float
    {
        return (float) collect(cart_items())->sum('subtotal');
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        static $cache = null;
        if ($cache === null) {
            $cache = \App\Models\Setting::pluck('value', 'key')->all();
        }
        return $cache[$key] ?? $default;
    }
}

if (!function_exists('whatsapp_number')) {
    function whatsapp_number($default = '628123456789'): string
    {
        return preg_replace('/\D/', '', setting('whatsapp', $default));
    }
}

if (!function_exists('whatsapp_display')) {
    function whatsapp_display($default = '628123456789'): string
    {
        $n = whatsapp_number($default);
        if (str_starts_with($n, '62')) {
            $n = '0' . substr($n, 2);
        }
        return preg_replace('/(\d{4})(\d{4})(\d+)/', '$1 $2 $3', $n);
    }
}

if (!function_exists('banner_dimensions')) {
    function banner_dimensions(): array
    {
        return [1600, 300];
    }
}

if (!function_exists('crop_banner_image')) {
    function crop_banner_image(string $srcPath, string $destPath, int $w = 1600, int $h = 600): bool
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        $info = @getimagesize($srcPath);
        if (!$info) {
            return false;
        }

        $type = $info[2];
        switch ($type) {
            case IMAGETYPE_JPEG:
                $src = @imagecreatefromjpeg($srcPath);
                break;
            case IMAGETYPE_PNG:
                $src = @imagecreatefrompng($srcPath);
                break;
            case IMAGETYPE_GIF:
                $src = @imagecreatefromgif($srcPath);
                break;
            case IMAGETYPE_WEBP:
                $src = @imagecreatefromwebp($srcPath);
                break;
            default:
                return false;
        }

        if (!$src) {
            return false;
        }

        $sw = imagesx($src);
        $sh = imagesy($src);

        $scale = max($w / $sw, $h / $sh);
        $rw = (int) round($sw * $scale);
        $rh = (int) round($sh * $scale);

        $resized = imagecreatetruecolor($rw, $rh);
        imagecopyresampled($resized, $src, 0, 0, 0, 0, $rw, $rh, $sw, $sh);

        $dx = (int) (($rw - $w) / 2);
        $dy = (int) (($rh - $h) / 2);

        $dest = imagecreatetruecolor($w, $h);
        imagecopy($dest, $resized, 0, 0, $dx, $dy, $w, $h);

        $ext = strtolower(pathinfo($destPath, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            imagealphablending($dest, false);
            imagesavealpha($dest, true);
            imagepng($dest, $destPath);
        } elseif ($ext === 'webp') {
            imagewebp($dest, $destPath);
        } else {
            imagejpeg($dest, $destPath, 90);
        }

        imagedestroy($src);
        imagedestroy($resized);
        imagedestroy($dest);

        return true;
    }
}
