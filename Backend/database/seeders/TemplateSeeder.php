<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = $this->defaults();

        foreach ($templates as $index => $template) {
            Template::query()->updateOrCreate(
                ['name' => $template['name'], 'category' => $template['category']],
                [
                    'html' => $template['html'],
                    'width' => $template['width'],
                    'height' => $template['height'],
                    'is_system' => true,
                    'thumbnail' => null,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    /**
     * @return list<array{name:string,category:string,width:int,height:int,html:string}>
     */
    private function defaults(): array
    {
        $cert = fn (string $title, string $body, string $color = '#46566B'): string => '<div style="width:794px;height:559px;box-sizing:border-box;padding:34px 48px;border:8px double '.$color.';font-family:Georgia,serif;text-align:center;background:#fffdf7"><div style="font-size:28px;font-weight:700;color:'.$color.'">[school_name]</div><div style="font-size:13px">[school_address]</div><hr><div style="font-size:32px;letter-spacing:2px;margin:16px 0">'.$title.'</div>'.$body.'<table style="width:100%;margin-top:56px;font-size:14px"><tr><td>Date: [issue_date]</td><td>Class Teacher</td><td>Principal</td></tr></table></div>';
        $p = fn (string $text): string => '<p style="font-size:17px;line-height:2;margin:0 20px">'.$text.'</p>';
        $idc = fn (string $head, string $rows, string $color): string => '<div style="width:324px;height:204px;box-sizing:border-box;border:2px solid '.$color.';border-radius:8px;font-family:Arial;font-size:11px;overflow:hidden;background:#fff"><div style="background:'.$color.';color:#fff;text-align:center;padding:6px;font-weight:700;font-size:13px">[school_name]</div><table style="width:100%;margin:6px"><tr><td style="width:80px;height:90px;border:1px solid #bbb;text-align:center">PHOTO</td><td style="padding-left:10px;line-height:1.7"><b>'.$head.'</b><br>'.$rows.'</td></tr></table><div style="position:absolute;margin-top:-10px;padding-left:8px;font-size:10px">[school_phone] | [school_address]</div></div>';
        $sig = '<table style="width:100%;margin-top:40px;font-size:13px"><tr><td>Class Teacher</td><td style="text-align:center">Parent</td><td style="text-align:right">Principal</td></tr></table>';
        $hdr = fn (string $color): string => '<div style="text-align:center;border-bottom:2px solid '.$color.';padding-bottom:8px"><div style="font-size:24px;font-weight:700;color:'.$color.'">[school_name]</div><div style="font-size:12px">[school_address] | [school_phone]</div></div>';

        return [
            ['name' => 'Bonafide Certificate — Classic', 'category' => 'Bonafide', 'width' => 794, 'height' => 559, 'html' => $cert('BONAFIDE CERTIFICATE', $p('This is to certify that <b>[student_name]</b>, son/daughter of <b>[father_name]</b>, is a bonafide student of this school, studying in Class <b>[class_section]</b> in the session <b>[academic_session]</b> (Admission No. <b>[admission_no]</b>). Date of birth: <b>[dob]</b>.'))],
            ['name' => 'Character Certificate', 'category' => 'Character Certificate', 'width' => 794, 'height' => 559, 'html' => $cert('CHARACTER CERTIFICATE', $p('This is to certify that <b>[student_name]</b>, son/daughter of <b>[father_name]</b>, studied in this school up to Class <b>[class_section]</b>. During this period the conduct and character of the student was <b>[conduct]</b>.'), '#2F3B4D')],
            ['name' => 'Transfer Certificate (TC)', 'category' => 'Transfer Certificate', 'width' => 559, 'height' => 794, 'html' => '<div style="width:559px;height:794px;box-sizing:border-box;padding:30px;border:2px solid #2F3B4D;font-family:Arial;font-size:13px">'.$hdr('#2F3B4D').'<h3 style="text-align:center;margin:14px 0">TRANSFER CERTIFICATE</h3><div style="text-align:right">TC No: [tc_no]</div><table style="width:100%;line-height:2.2"><tr><td>1. Name of student</td><td><b>[student_name]</b></td></tr><tr><td>2. Father\'s name</td><td>[father_name]</td></tr><tr><td>3. Mother\'s name</td><td>[mother_name]</td></tr><tr><td>4. Date of birth</td><td>[dob] ([dob_words])</td></tr><tr><td>5. Admission No / Date</td><td>[admission_no] / [admission_date]</td></tr><tr><td>6. Class last studied</td><td>[class_section]</td></tr><tr><td>7. Reason for leaving</td><td>[reason_leaving]</td></tr><tr><td>8. General conduct</td><td>[conduct]</td></tr></table>'.$sig.'</div>'],
            ['name' => 'Course Certificate — Modern', 'category' => 'Course Certificate', 'width' => 794, 'height' => 559, 'html' => '<div style="width:794px;height:559px;box-sizing:border-box;display:flex;font-family:Arial;background:#fff"><div style="width:90px;background:#2F3B4D"></div><div style="padding:50px 60px"><div style="color:#2FB8E6;font-weight:700;letter-spacing:3px;font-size:12px">[school_name]</div><h1 style="margin:20px 0 6px;font-size:34px;color:#2F3B4D">[certificate_title]</h1><p style="color:#6b7785">Awarded to</p><h2 style="color:#2F3B4D">[student_name]</h2><p>for successfully completing <b>[course_title]</b> on [completion_date].</p><p style="font-size:12px;color:#6b7785;margin-top:100px">Certificate No: [certificate_no] &nbsp;|&nbsp; [principal_name], Principal</p></div></div>'],
            ['name' => 'Admit Card', 'category' => 'Admit Card', 'width' => 794, 'height' => 559, 'html' => '<div style="width:794px;height:559px;box-sizing:border-box;padding:30px;border:2px solid #46566B;font-family:Arial;font-size:14px">'.$hdr('#46566B').'<h3 style="text-align:center;background:#EEF1F4;padding:6px;margin:14px 0">ADMIT CARD — [exam_name]</h3><table style="width:100%;line-height:2.1"><tr><td>Student</td><td><b>[student_name]</b></td><td rowspan="4" style="width:110px;border:1px solid #bbb;text-align:center">PHOTO</td></tr><tr><td>Class &amp; Section</td><td>[class_section]</td></tr><tr><td>Roll No</td><td>[roll_no]</td></tr><tr><td>Admission No</td><td>[admission_no]</td></tr></table><p style="margin-top:14px">[exam_table]</p>'.$sig.'</div>'],
            ['name' => 'Student ID Card', 'category' => 'Id Card', 'width' => 324, 'height' => 204, 'html' => $idc('[student_name]', 'Class: [class_section]<br>Adm No: [admission_no]<br>DOB: [dob]<br>Blood: [blood_group]', '#46566B')],
            ['name' => 'Staff ID Card', 'category' => 'Staff Id Card', 'width' => 324, 'height' => 204, 'html' => $idc('[staff_name]', '[designation]<br>Emp ID: [employee_id]<br>Dept: [department]<br>Ph: [student_phone]', '#2F3B4D')],
            ['name' => 'Fee Receipt', 'category' => 'Fee Receipt', 'width' => 794, 'height' => 559, 'html' => '<div style="width:794px;height:559px;box-sizing:border-box;padding:30px;border:1px solid #bbb;font-family:Arial;font-size:14px">'.$hdr('#2FB8E6').'<div style="display:flex;justify-content:space-between;margin:14px 0"><b>FEE RECEIPT</b><span>Receipt No: [receipt_no] &nbsp; Date: [issue_date]</span></div><p>Received from <b>[student_name]</b> (Class [class_section], Adm No [admission_no]), parent <b>[father_name]</b>.</p>[fee_table]<p style="margin-top:14px">Total paid: <b>₹[amount_paid]</b> ([amount_words]) via [payment_mode]. Balance: ₹[balance]</p>'.$sig.'</div>'],
            ['name' => 'CBSE Term-Wise Report Card', 'category' => 'Marksheet', 'width' => 559, 'height' => 794, 'html' => '<div style="width:559px;height:794px;box-sizing:border-box;padding:24px;border:2px solid #E5566A;font-family:Arial;font-size:12px">'.$hdr('#E5566A').'<div style="background:#E5566A;color:#fff;text-align:center;padding:4px;margin:10px 0;font-weight:700">CLASS [class_section] · REPORT CARD · [academic_session]</div><table style="width:100%;line-height:1.9"><tr><td>Student</td><td>[student_name]</td><td>Adm No</td><td>[admission_no]</td></tr><tr><td>Father</td><td>[father_name]</td><td>Roll No</td><td>[roll_no]</td></tr></table><p>[consolidated_marks_table]</p><p><b>Result:</b> [result_status] &nbsp; <b>Rank:</b> [rank]</p><p><b>Remarks:</b> [teacher_remark]</p>'.$sig.'</div>'],
            ['name' => 'Birthday Card', 'category' => 'Birthday Card', 'width' => 794, 'height' => 559, 'html' => '<div style="width:794px;height:559px;box-sizing:border-box;padding:40px;border:10px dashed #F0956B;background:#fffaf0;text-align:center;font-family:Georgia,serif"><div style="font-size:16px">[school_name]</div><h1 style="color:#F0956B;font-size:54px;margin:50px 0 10px">Happy Birthday!</h1><h2 style="color:#2FB8E6">[first_name]</h2><p style="font-size:18px">Wishing you a day full of joy and a year full of success.<br>Class [class_section]</p><p style="margin-top:90px;font-size:14px">With love, [principal_name] &amp; the whole school family</p></div>'],
            ['name' => 'Festival Banner', 'category' => 'Festival Banner', 'width' => 794, 'height' => 280, 'html' => '<div style="width:794px;height:280px;box-sizing:border-box;padding:50px;background:linear-gradient(120deg,#2F3B4D,#46566B);color:#EDC47C;text-align:center;font-family:Georgia,serif"><div style="font-size:16px;color:#fff">[school_name]</div><h1 style="font-size:52px;margin:14px 0">Happy Diwali!</h1><div style="color:#E0F5FC">Wishing you light, joy and prosperity</div></div>'],
            ['name' => 'General Notice', 'category' => 'General', 'width' => 559, 'height' => 794, 'html' => '<div style="width:559px;height:794px;box-sizing:border-box;padding:30px;font-family:Arial;font-size:14px;border:1px solid #bbb">'.$hdr('#46566B').'<h3 style="text-align:center;text-decoration:underline;margin:18px 0">NOTICE</h3><div style="text-align:right">Date: [issue_date]</div><p style="line-height:1.9;margin-top:20px">Dear Parents/Guardians of [class_section],<br><br>Write your notice here. Replace this text and add placeholders from the panel on the right.</p><div style="margin-top:200px;text-align:right">[principal_name]<br>Principal</div></div>'],
        ];
    }
}
