<?php
namespace App\Services\V1;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class FileUploadService
{
    /**
     * الملفات المسموحة (MIME)
     */
    private array $allowedMimeTypes = [
        'application/pdf',
        'image/jpeg',
        'image/png',
    ];

    /**
     * الحجم الأقصى (500KB)
     */
  private int $maxSize = 500 * 1024; // 512000 bytes
    /**
     * رفع ملف واحد أو عدة ملفات مع تصنيف حسب النوع
     *
     * @param UploadedFile|array $files
     * @param string $attachmentType
     * @param string $baseDirectory
     * @return array قائمة بالمسارات المرفوعة
     */
public function uploadMultiple(UploadedFile|array $files, string $attachmentType, string $baseDirectory = 'beneficiaries'): array
{
    if ($files instanceof UploadedFile) {
        $files = [$files];
    }

    $paths = [];

    foreach ($files as $file) {
        $this->validate($file);

        $relativeDirectory = $this->buildDirectory($baseDirectory, $attachmentType);

        $directory = public_path($relativeDirectory);

        $filename  = $this->generateSafeName($file);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file->move($directory, $filename);

        // نحفظ المسار النسبي لاستخدامه في العرض
        $paths[] = "{$relativeDirectory}/{$filename}";
    }

    return $paths;
}



    /**
     * التحقق الأمني لكل ملف
     */
    private function validate(UploadedFile $file): void
    {
        // MIME Type
        if (! in_array($file->getMimeType(), $this->allowedMimeTypes)) {
            throw ValidationException::withMessages([
                'file' => 'نوع الملف غير مسموح',
            ]);
        }

        // حجم الملف
        if ($file->getSize() > $this->maxSize) {
            throw ValidationException::withMessages([
           'file' => 'حجم الملف يجب ألا يتجاوز 500 كيلوبايت',            ]);
        }

        // صلاحية الملف
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'الملف غير صالح',
            ]);
        }

        // حماية ضد Double Extension
        $originalName = $file->getClientOriginalName();
        if (substr_count($originalName, '.') > 1) {
            throw ValidationException::withMessages([
                'file' => 'الملف يحتوي على امتداد غير مسموح',
            ]);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        $mimeMap = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        if (! isset($mimeMap[$ext]) || $mimeMap[$ext] !== $file->getMimeType()) {
            throw ValidationException::withMessages([
                'file' => 'امتداد الملف لا يتوافق مع نوعه',
            ]);
        }
    }

    /**
     * توليد اسم آمن وغير قابل للتخمين
     */
    private function generateSafeName(UploadedFile $file): string
    {
        return Str::uuid() . '.' . $file->getClientOriginalExtension();
    }

    /**
     * إنشاء مسار تخزين لكل نوع مرفق
     */
private function buildDirectory(string $baseDirectory, string $attachmentType): string
{
    // تحويل الاسم إلى slug صالح للمجلد
    $typeDirectory = Str::slug($attachmentType);

    // المجلد النهائي لكل نوع
    return "{$baseDirectory}/{$typeDirectory}";
}

}
