<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicacionArchivo extends Model
{
    protected $table = 'publicacion_archivos';

    protected $fillable = [
        'id_publicacion',
        'nombre_archivo',
        'ruta',
        'mime',
        'tamano',
    ];

    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class, 'id_publicacion');
    }

    public function esImagen()
    {
        if ($this->mime) {
            return str_starts_with($this->mime, 'image/');
        }
        $ext = strtolower(pathinfo($this->nombre_archivo, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
    }

    public function esVideo()
    {
        if ($this->mime) {
            return str_starts_with($this->mime, 'video/');
        }
        $ext = strtolower(pathinfo($this->nombre_archivo, PATHINFO_EXTENSION));
        return in_array($ext, ['mp4', 'webm', 'ogg']);
    }

    public function esAudio()
    {
        if ($this->mime) {
            return str_starts_with($this->mime, 'audio/');
        }
        $ext = strtolower(pathinfo($this->nombre_archivo, PATHINFO_EXTENSION));
        return in_array($ext, ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac']);
    }

    public function esPdf()
    {
        if ($this->mime) {
            return str_starts_with($this->mime, 'application/pdf');
        }
        $ext = strtolower(pathinfo($this->nombre_archivo, PATHINFO_EXTENSION));
        return $ext === 'pdf';
    }

    public function tamanoLegible()
    {
        if (!$this->tamano) {
            return null;
        }
        $bytes = $this->tamano;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public function icono()
    {
        $ext = strtolower(pathinfo($this->nombre_archivo, PATHINFO_EXTENSION));
        return match ($ext) {
            'pdf' => 'fa-file-pdf',
            'doc', 'docx' => 'fa-file-word',
            'xls', 'xlsx', 'csv' => 'fa-file-excel',
            'ppt', 'pptx' => 'fa-file-powerpoint',
            'zip', 'rar', '7z' => 'fa-file-zipper',
            'txt' => 'fa-file-lines',
            default => 'fa-file',
        };
    }
}
