<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = ['title', 'description', 'price', 'stock', 'cover_photo', 'genre_id', 'author_id'];


    // ✅ Relasi ke Genre
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    // ✅ Relasi ke Author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // ✅ Relasi ke Transaction (satu buku bisa ada di banyak transaksi)
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
