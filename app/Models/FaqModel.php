<?php
namespace App\Models;
use CodeIgniter\Model;

class FaqModel extends Model
{
    protected $table = 'jakloth_faq_question';
    protected $primaryKey = 'id';
    protected $allowedFields = ['faq_question_text'];

    public function getFaqsWithAnswers()
    {
        return $this->select('jakloth_faq_question.id, jakloth_faq_question.faq_question_text, jakloth_faq_answer.faq_answer_text')
                    ->join('jakloth_faq_answer', 'jakloth_faq_answer.faq_question_id = jakloth_faq_question.id', 'left')
                    ->orderBy('jakloth_faq_question.id', 'ASC')
                    ->findAll();
    }
}
