<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait ImageUpload
{
    public function imageUploadTrait($query, $old = null): string
    {
        $allowExt = ['jpeg', 'png', 'jpg', 'gif', 'svg'];
        $ext = strtolower($query->getClientOriginalExtension());

        if ($query->getSize() > 5100000) {
            notify()->error(__('Max file size:5MB '), 'Error');

            return redirect()->back();
        }

        if (! in_array($ext, $allowExt)) {
            notify()->error(__('Only allow : jpeg, png, jpg, gif, svg'), 'Error');

            return redirect()->back();
        }

        if ($old !== null) {
            self::delete($old);
        }

        $image_name = Str::random(20);
        $image_full_name = $image_name.'.'.$ext;
        $upload_path = 'assets/global/images/';
        $image_url = $upload_path.$image_full_name;
        $success = $query->move($upload_path, $image_full_name);

        return str_replace('assets/', '', $image_url);
    }

    public function fileUpload($query, $old = null)
    {
        $file = $query;
        $file_name = $file->getClientOriginalName();
        $file->move('assets/global/files/', $file_name);

        if ($old !== null) {
            self::delete($old);
        }

        return str_replace('assets/', '', 'assets/global/files/'.$file_name);
    }

    protected function delete($path)
    {
        if (file_exists('assets/'.$path)) {
            @unlink('assets/'.$path);
        }
    }
}
