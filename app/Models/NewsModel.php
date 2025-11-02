<?php
namespace App\Models;
use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table = 'jakloth_news';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'news_image', 'news_date', 'news_tags', 
        'news_title', 'news_url', 'news_text'
    ];
}
