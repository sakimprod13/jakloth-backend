<?php
namespace App\Models;
use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table = 'jakloth_testimonial';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'testimonial_image',
        'testimonial_text',
        'testimonial_name',
        'testimonial_subtext'
    ];
}
