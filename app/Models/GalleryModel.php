<?php
namespace App\Models;
use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table = 'jakloth_gallery';
    protected $primaryKey = 'id';
    protected $allowedFields = ['gallery_image', 'galley_url'];
}
