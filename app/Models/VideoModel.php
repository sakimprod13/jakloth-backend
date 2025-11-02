<?php

namespace App\Models;

use CodeIgniter\Model;

class VideoModel extends Model
{
    protected $table            = 'jakloth_video';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'video_left_image1',
        'video_left_image2',
        'video_right_image1',
        'video_shape_image',
        'video_top_shape_image',
        'video_text',
        'video_thumbnail',
        'video_url',
        'created_at',
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $returnType       = 'array';
}
