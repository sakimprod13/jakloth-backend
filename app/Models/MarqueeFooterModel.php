<?php
namespace App\Models;
use CodeIgniter\Model;

class MarqueeFooterModel extends Model
{
    protected $table = 'jakloth_marquee_footer';
    protected $primaryKey = 'id';
    protected $allowedFields = ['marquee_footer_image', 'marquee_footer_text'];
}
