<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Csv\Writer;
use Codedge\Fpdf\Fpdf\Fpdf;

use function PHPUnit\Framework\isEmpty;

class ReportGenerateController extends Controller
{
    // public function report_generate_system()
    // {
    //     return view ('report_system', compact('data'));
    // }

    public function report_hospital_submit(Request $request)
    {
        $HIN = $request->input('HIN');
        $institutionType = $request->input('institution_type');
        $systemName = $request->input('system_name');
        $form = $request->input('form_name');
        $form_status = $request->input('form_status');

        // dd($form);

        switch ($form_status) {
            case 'Approved':
                $form_status = 1;
                break;
            case 'Pending':
                $form_status = NULL;
                break;
            case 'Rejected':
                $form_status = 2;
                break;
            case 'Reverted':
                $form_status = 3;
                break;
            case 'all':
                $form_status = 'all';
                break;
            case null:
                $form_status = 'all';
                break;
        }

        $query = DB::table(function ($subquery) use ($form) {
            if ($form == 'all') {
                $subquery->select(
                    'institution_name',
                    'institution_type',
                    'Longitude',
                    'Latitude',
                    'institution_location',
                    'system_name',
                    'focus_area',
                    'system_category',
                    'system_challenges',
                    'version',
                    'release_year',
                    'no_of_workers',
                    'no_of_facilities'
                )
                    ->from('form_one')
                    ->unionAll(DB::table('form_two')->select(
                        'institution_name',
                        'institution_type',
                        'Longitude',
                        'Latitude',
                        'institution_location',
                        'system_name',
                        'focus_area',
                        'system_category',
                        'system_challenges',
                        'version',
                        'release_year',
                        'no_of_workers',
                        'no_of_facilities'
                    ))
                    ->unionAll(DB::table('form_three')->select(
                        'institution_name',
                        'institution_type',
                        'Longitude',
                        'Latitude',
                        'institution_location',
                        'system_name',
                        'focus_area',
                        'system_category',
                        'system_challenges',
                        'version',
                        'release_year',
                        'no_of_workers',
                        'no_of_facilities'
                    ));
            } else {
                $subquery = DB::table($form)->select(
                    'institution_name',
                    'institution_type',
                    'Longitude',
                    'Latitude',
                    'institution_location',
                    'system_name',
                    'focus_area',
                    'system_category',
                    'system_challenges',
                    'version',
                    'release_year',
                    'no_of_workers',
                    'no_of_facilities'
                );
            }
        }, 'allForms');

        if ($HIN != 'all') {
            $query->where('allForms.institution_name', $HIN);
        }

        if ($institutionType != 'all') {
            $query->where('allForms.institution_type', $institutionType);
        }

        if ($systemName != 'all') {
            $query->where('allForms.system_name', $systemName);
        }

        if ($form_status != 'all') {
            $query->where('allForms.moh_status', $form_status);
        }

        $data = $query->get();

        return response()->json(['success' => true, 'message' => 'Data received', 'data' => $data]);
    }

    public function report_approved_software_submit(Request $request)
    {

        $request->validate(
            [
                "form_name" => 'required',
                'system_name' => 'required',
            ],
            [
                "form_name.required" => 'field is required to genereate report',
                "system_name.required" => 'field is required to genereate report',
            ],
        );
        $form = $request->input('form_name');
        $system_name = $request->input('system_name');
        $form_status = $request->input('form_status');

        switch ($form_status) {
            case 'Approved':
                $form_status = 1;
                break;
            case 'Pending':
                $form_status = NULL;
                break;
            case 'Rejected':
                $form_status = 2;
                break;
            case 'Reverted':
                $form_status = 3;
                break;
            case 'all':
                $form_status = 'all';
                break;
            case null:
                $form_status = 'all';
                break;
        }

        $query = DB::table($form);

        if ($system_name != 'all') {
            $query->where('system_name', $system_name);
        }

        if ($form_status != 'all') {
            $query->where('form_status', $form_status);
        }

        $data = $query->get();

        if ($data->count() == 0) {
            //if there no any data
            return redirect()->back()->with('message', 'No results found.');
        } else {
            //if there any data 
            if ($form == 'form_one') {
                $this->frmOne($data);
            } elseif ($form == 'form_two') {
                $this->frmTwo($data);
            } elseif ($form == 'form_three') {
                dd($data);
            }
        }
    }

    function frmOne($data)
    {

        $pdf = new Fpdf();
        // Define table headers(  add header and data one by one)
        $headers = array(
            'Institution',
            'Health Institution Type',
            'Longitude',
            'Latitude',
            'Health Institution Location',
            'Name of the Health Information System/Digital Health Solution',
            'Health Focus Area',
            'Health system category',
            'Health system challenges',
            'version',
            'Release year',
            'No of health care workers',
            'No of health care facilities',
            'Overview of digital health Implementation',
            'The primary purpose of the solution',
            'Start date',
            'Current stage',
            'Summary of the proposal',
            'Proposed Solution',
            'If existing solutions are available for the same scope, rationale of the proposed solution',
            'What other system do you interoperate with?',
            'What data standards does your digital health project use?',
            'What information security standards does your digital health project use?',
            'Places (category) of Implementation',
            'Copyright details',
            'Licensing Type',
            'Ownership [Person(s) / Organisation(s)]',
            // 'Owners category',
            // 'Front end user category of the proposing system',
            'Deliverables',
            'Link to code documentation (optional)',
            'Link to a demo of the solution (Optional)',
            'Link to the solution wiki page (Optional)',
            'Technical Details',
            'Nature of the development',
            'Funding details',
            // 'Funding source',
            'Approximate cost of development',
            'Conflicts of interests',
            'Reusability Support',
            'Implementation mechanism/support',
            'Training support',
            'Investment Partner',
            'Investment Partner contact number',
            'Investment Partner email',
            'Implementing Partner',
            'Implementing Partner contact number',
            'Implementing Partner contact email'
        );
        // Define table data
        foreach ($data as $col) {
            $date[] = array(
                $col->institution_name,
                $col->institution_type,
                $col->Longitude,
                $col->Latitude,
                $col->institution_location,
                $col->system_name,
                $col->focus_area,
                $col->system_category,
                $col->system_challenges,
                $col->version,
                $col->release_year,
                $col->no_of_workers,
                $col->no_of_facilities,
                $col->main_scope,
                $col->primary_purpose,
                $col->project_start_date,
                $col->current_stage,
                $col->proposal_intervention,
                $col->proposed_solution,
                $col->rationale_of_proposed_solution,
                $col->other_systems,
                $col->data_standards,
                $col->security_standards,
                $col->implementation_place,
                $col->copyright_details,
                $col->licensing_type,
                $col->ownership,
                // $noll->ownership,
                // $noll->field_value,
                $col->deliverables,
                $col->code_link,
                $col->demo_link,
                $col->wiki_link,
                $col->project_start_date,
                $col->software_nature,
                $col->funding_source,
                // $nell->field_value,
                $col->development_cost,
                $col->conflicts,
                $col->project_start_date,
                $col->implementation_mechanism,
                $col->training_support,
                $col->investment_partner,
                $col->investor_contact,
                $col->investor_email,
                $col->implementing_partner,
                $col->implementor_contact,
                $col->implementor_email
            );
        }


        for ($j = 0; $j < count($data); $j++) {
            $colWidth = 0;
            $colHeight = 10;

            $pdf->AddPage('P', 'A4');
            // Set font
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(50, 30, $headers[0] . ' : ' . $date[$j][0], 0, 1, 1);
            for ($i = 0; $i < count($headers); $i++) {
                $col =  $headers[$i] . '                  : ' . $date[$j][$i];
                // if (strlen($col) > 60) {
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($col, 0, strlen($headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($col, strlen($headers[$i]) + 3), 0, 1);
                // } else {
                //     $pdf->SetFont('Arial', 'B', 12);
                //     $pdf->Cell($colWidth, $colHeight, substr($col, 0, strlen($headers[$i]) + 3), 0, 0 , 'B');

                //     $pdf->SetFont('Arial', '', 12);
                //     $pdf->Cell($colWidth, $colHeight, substr($col,strlen($headers[$i]) + 3), 0, 1, 'B');
                // }
            }
        }

        $pdf->Ln();

        $pdf->Output('sldha_form_one.pdf', 'D'); // Output the PDF document
    }

    function frmTwo($data)
    {
        $pdf = new Fpdf();
        // Define table headers(  add header and data one by one)
        $headers = array(
            'institution ID',
            'Institution',
            'Health Institution Type',
            'Longitude',
            'Latitude',
            'Health Institution Location',
            'Name of the Health Information System/Digital Health Solution',
            'Health Focus Area',
            'Health system category',
            'Health system challenges',
            'version',
            'Release year',
            'No of health care workers',
            'No of health care facilities',
            'Overview of digital health Implementation',
            'The primary purpose of the solution',
            'Start date',
            'Current stage',
            'Summary of the proposal',
            'Proposed Solution',
            'If existing solutions are available for the same scope, rationale of the proposed solution',
            'What other system do you interoperate with?',
            'What data standards does your digital health project use?',
            'What information security standards does your digital health project use?',
            'Places (category) of Implementation',
            'Copyright details',
            'Licensing Type',
            'Ownership [Person(s) / Organisation(s)]',
            // 'Owners category',
            // 'Front end user category of the proposing system',
            // 'Deliverables',
            'Link to code documentation (optional)',
            'Link to a demo of the solution (Optional)',
            'Link to the solution wiki page (Optional)',
            'Technical Details',
            'Nature of the development',
            // 'Funding details',
            // 'Funding source',
            'Approximate cost of development',
            'Conflicts of interests',
            // 'Reusability Support',
            // 'Implementation mechanism/support',
            // 'Training support',
            // 'Investment Partner',
            // 'Investment Partner contact number',
            // 'Investment Partner email',
            // 'Implementing Partner',
            // 'Implementing Partner contact number',
            // 'Implementing Partner contact email'
        );
        // Define table data
        foreach ($data as $col) {
            $date[] = array(
                $col->institution_id,
                $col->institution_name,
                $col->institution_type,
                $col->Longitude,
                $col->Latitude,
                $col->institution_location,
                $col->system_name,
                $col->focus_area,
                $col->system_category,
                $col->system_challenges,
                $col->version,
                $col->release_year,
                $col->no_of_workers,
                $col->no_of_facilities,
                $col->main_scope,
                $col->primary_purpose,
                $col->project_start_date,
                $col->current_stage,
                $col->proposal_intervention,
                $col->proposed_solution,
                $col->rationale_of_proposed_solution,
                $col->other_systems,
                $col->data_standards,
                $col->security_standards,
                $col->implementation_place,
                $col->copyright_details,
                $col->licensing_type,
                $col->ownership,
                // $noll->ownership,
                // $noll->field_value,
                // $col->deliverables,
                $col->code_link,
                $col->demo_link,
                $col->wiki_link,
                $col->project_start_date,
                $col->software_nature,
                // $col->funding_source,
                // $nell->field_value,
                $col->development_cost,
                $col->conflicts,
                // $col->project_start_date,
                // $col->implementation_mechanism,
                // $col->training_support,
                // $col->investment_partner,
                // $col->investor_contact,
                // $col->investor_email,
                // $col->implementing_partner,
                // $col->implementor_contact,
                // $col->implementor_email

            );
            $developer_details = DB::table('developer_team')
                ->where('developer_team.form_two_id', '=', $col->institution_id)
                ->get();



            foreach ($developer_details as $key => $result) {
                if (empty($result->member_name)) {
                    $result->member_name = '';
                    dd($result->member_name);
                }
                if (empty($result->member_email)) {
                    $result->member_email = '';
                }

                if (empty($result->form_two_id)) {
                    $result->form_two_id = '';
                }

                $other_developer_details[] = array(
                    $result->form_two_id,
                    $result->member_name,
                    $result->member_email
                );
            }
        }


        $headers1 = array(
            'institution ID',
            'Name of the Developer',
            'Contact Number of the Developer',
            'E-mail of the Developer',
            // 'Names / emails of the Team Members',
            'Principal contact: Name:',
            'Principal contact: Email:',
            // '***Other Team Members: Developer Name',
            // '***Other Team Members: Developer Email',
            // 'Technical details',
            'Software architecture document',
            'Database structure document',
            'Technical and the interoperability standards used',
            'System security certificates',
            'Piloting Duration',
            'Institutions where the system is piloted',
        );

        foreach ($data as $col1) {
            $dev[] = array(
                $col1->institution_id,
                $col1->developer_name,
                $col1->developer_contact,
                $col1->developer_email,
                $col1->principal_contact,
                $col1->principal_email,
                $col1->software_architecture,
                $col1->database_structure,
                $col1->technical_standards,
                $col1->security_certificates,
                $col1->piloting_duration,
                $col1->piloted_institution,
            );
        }

        for ($j = 0; $j < count($data); $j++) {

            $pdf->AddPage('P', 'A4');

            $colWidth = 0;
            $colHeight = 10;
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(50, 30, $headers[0] . ' : ' . $date[$j][1], 0, 1, 1);

            //in this for loop started with '1' because i pass a data that no need of show in pdf and add that to a key value as '0'
            for ($i = 1; $i < count($headers); $i++) {

                $col =  $headers[$i] . '            :  ' . $date[$j][$i];

                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($col, 0, strlen($headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($col, strlen($headers[$i]) + 3), 0, 1);
            }

            //developer details header and afterwards rows
            $pdf->SetFont('Arial', 'U', 14);
            $pdf->Cell(50, $colHeight, 'Details of Developer', 0, 1, 1);
            $pdf->Cell($colWidth, $colHeight, 'Other Developer Name', 1);
            $pdf->Cell($colWidth, $colHeight, 'Other Developer Contact Email', 1);
            $pdf->Ln();
            foreach ($other_developer_details as $other_developer_detail) {
                if ($other_developer_detail[0] == $dev[$j][0]) {
                    $pdf->SetFont('Arial', 'B', 12);
                    $pdf->MultiCell($colWidth, $colHeight, $other_developer_detail[1], 1);

                    $pdf->SetFont('Arial', 'B', 12);
                    $pdf->MultiCell($colWidth, $colHeight, $other_developer_detail[2], 1);

                    $pdf->Ln();
                }
            }
            for ($i = 1; $i < count($headers1); $i++) {

                $col1 =   $headers1[$i] . '              :   ' . $dev[$j][$i];
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($col1, 0, strlen($headers1[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($col1, strlen($headers1[$i]) + 3), 0, 1);
            }
        }

        $pdf->Ln();

        $pdf->Output('sldha_form_two.pdf', 'D'); // Output the PDF document
    }
}
