<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trade extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'user_id',
        'user_book_id',
        'pesan',
        'lokasi',
        'jumlah',
        'konfirmasi',
        'status',
    ];


    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function userBook()
    {
        return $this->belongsTo(Book::class, 'user_book_id');
    }

    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
