<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Csv\Writer;
use Codedge\Fpdf\Fpdf\Fpdf;

use function PHPUnit\Framework\isEmpty;

class ReportGenerateController extends Controller
{

    public function report_hospital_submit(Request $request)
    {

        $HIN = $request->input('HIN');
        $institutionType = $request->input('institution_type');
        $systemName = $request->input('system_name');
        $form = $request->input('form_name');
        $form_status = $request->input('form_status');
        $form_status_hospital = $request->input('form_status_hospital');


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

        switch ($form_status_hospital) {
            case 'Approved':
                $form_status_hospital = 1;
                break;
            case 'Pending':
                $form_status_hospital = NULL;
                break;
            case 'Rejected':
                $form_status_hospital = 2;
                break;
            case 'Reverted':
                $form_status_hospital = 3;
                break;
            case 'all':
                $form_status_hospital = 'all';
                break;
            case null:
                $form_status_hospital = 'all';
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
                    'no_of_facilities',
                    'moh_status',
                    'status'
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
                        'no_of_facilities',
                        'moh_status',
                        'status'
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
                        'no_of_facilities',
                        'moh_status',
                        'status'
                    ));
            } else {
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
                    'no_of_facilities',
                    'moh_status',
                    'status'
                )
                    ->from($form);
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

        if ($form_status_hospital != 'all') {
            $query->where('allForms.status', $form_status_hospital);
        }

        $data = $query->get();

        // if ($request->validate->fails()) {
        //     return response()->json(['errors' => $request->validate->errors()]);
        // }

        return response()->json(['success' => true, 'message' => 'Data received', 'data' => $data]);
    }

    public function report_approved_software_submit(Request $request)
    {

        $request->validate(
            [
                "form_name" => 'required',
                'system_name' => 'required',
                'form_status' => 'required',
                'form_status_hospital' => 'required',
            ],
            [
                "form_name.required" => 'Please select a form name.',
                "system_name.required" => 'Please select a health information system.',
                "form_status.required" => 'Please select a status (MOH).',
                "form_status_hospital.required" => 'Please select a status (Hospital).',
            ],
        );
        $form = $request->input('form_name');
        $system_name = $request->input('system_name');
        $form_status = $request->input('form_status');
        $form_status_hospital = $request->input('form_status_hospital');

        // dd($form_status);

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

        switch ($form_status_hospital) {
            case 'Approved':
                $form_status_hospital = 1;
                break;
            case 'Pending':
                $form_status_hospital = NULL;
                break;
            case 'Rejected':
                $form_status_hospital = 2;
                break;
            case 'Reverted':
                $form_status_hospital = 3;
                break;
            case 'all':
                $form_status_hospital = 'all';
                break;
            case null:
                $form_status_hospital = 'all';
                break;
        }

        $query = DB::table($form);

        if ($system_name != 'all') {
            $query->where('system_name', $system_name);
        }

        if ($form_status != 'all') {
            $query->where('moh_status', $form_status);
        }

        if ($form_status_hospital != 'all') {
            $query->where('status', $form_status_hospital);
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
                $this->frmThree($data);
            }
        }
    }

    function frmOne($data)
    {
        $pdf = new Fpdf();
        // Define table headers(  add header and data one by one)
        $headers = array(
            'Id',
            'Institution',
            'Health Institution Type',
            'Longitude',
            'Latitude',
            'Health Institution Location',
            'Name of the Health Information System/Digital Health Solution',
            'Health Focus Area',
            'Health System Category',
            'Health System Challenges',
            'Version',
            'Release Year',
            'No of Health Care Workers',
            'No of Health Care Facilities',
            'Overview of Digital Health Implementation',
            'The Primary Purpose of the Solution',
            'Start Date',
            'Current Stage',
            'Summary of the Proposal',
            'Proposed Solution',
            'If existing solutions are available for the same scope, rationale of the proposed solution',
            'What other system do you interoperate with?',
            'What data standards does your digital health project use?',
            'What information security standards does your digital health project use?',
            'Places (category) of Implementation',
            // 'Copyright Details',
            // 'Licensing Type',
            // 'Ownership [Person(s) / Organisation(s)]',
            // 'Owners category',
            // 'Front end user category of the proposing system',
            'Deliverables',
            'Link to Code Documentation (optional)',
            'Link to a Demo of the Solution (Optional)',
            'Link to the Solution Wiki Page (Optional)',
            'Technical Details',
            'Nature of the Development',
            'Funding Details',
            // 'Funding source',
            'Approximate Cost of Development',
            'Conflicts of Interests',
            'Reusability Support',
            'Implementation Mechanism/Support',
            'Training Support',
            'Investment Partner',
            'Investment Partner Contact Number',
            'Investment Partner Email',
            'Implementing Partner',
            'Implementing Partner Contact Number',
            'Implementing Partner Contact Email'
        );
        // Define status of tables that retrieving data through database
        $owner_status = 0;
        $deliverables_details_status = 0;
        $funding_details_status = 0;


        foreach ($data as $col) {
            $date[] = array(
                $col->id,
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
                // $col->copyright_details,
                // $col->licensing_type,
                // $col->ownership,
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

            // getting and set owner details
            $ownership_details = DB::table('form_one_owner_category')
                ->where('form_one_owner_category.form_one_id', '=', $col->id)
                ->get();
            if (!$ownership_details->isEmpty()) {
                $owner_status = 1;
            }

            foreach ($ownership_details as $result) {
                $ownership_details_arr[] = array(
                    $result->form_one_id,
                    $result->field_value,
                );
            }
            //getting and set deliverable details
            $deliverables_details = DB::table('form_one_deliverables')
                ->where('form_one_deliverables.form_one_id', '=', $col->id)
                ->get();
            if (!$deliverables_details->isEmpty()) {
                $deliverables_details_status = 1;
            }

            foreach ($deliverables_details as $result) {

                $deliverables_details_arr[] = array(
                    $result->form_one_id,
                    $result->field_value,
                );
            }

            //getting and set funding details
            $funding_details = DB::table('form_one_funding_source')
                ->where('form_one_funding_source.form_one_id', '=', $col->id)
                ->get();

            if (!$funding_details->isEmpty()) {
                $funding_details_status = 1;
            }

            foreach ($funding_details as $result) {

                $funding_details_arr[] = array(
                    $result->form_one_id,
                    $result->field_value,
                );
            }

            // copyright details
            $copyright_headers = array(
                'ID',
                'Licensing Type',
                'Ownership [Person(s) / Organisation(s)]',
            );

            foreach ($data as $col) {
                $copyright[] = array(
                    $col->id,
                    $col->licensing_type,
                    $col->ownership,
                );
            }
        }


        // create pdf for form one
        for ($j = 0; $j < count($data); $j++) {
            $colWidth = 0;
            $colHeight = 10;

            $pdf->AddPage('P', 'A4');
            // Set font
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(50, 30, $headers[1] . ' : ' . $date[$j][1], 0, 1, 1);
            for ($i = 1; $i < count($headers); $i++) {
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

            $col2Width = 100;


            //copyright details
            $pdf->SetFont('Arial', 'U', 14);
            $pdf->Cell(50, $colHeight, 'Copyright Details', 0, 1, 1);

            for ($i = 1; $i < count($copyright_headers); $i++) {

                $row1 =   $copyright_headers[$i] . '              :   ' . $copyright[$j][$i];
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row1, 0, strlen($copyright_headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row1, strlen($copyright_headers[$i]) + 3), 0, 1);
            }

            // Ownership table
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col2Width, $colHeight, 'Owner Category Details', 1);
            $pdf->Ln();
            if ($owner_status == 1) {

                foreach ($ownership_details_arr as $ownership_detail) {
                    if ($ownership_detail[0] == $date[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col2Width, 10, $ownership_detail[1], 1);
                        $pdf->Ln();
                    }
                }
            }


            // Deliverables table
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col2Width, $colHeight, 'Details of Deliverables', 1);
            $pdf->Ln();
            // dd($deliverables_details);
            if ($deliverables_details_status == 1) {
                foreach ($deliverables_details_arr as $deliverable_detail) {
                    if ($deliverable_detail[0] == $date[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col2Width, 10, $deliverable_detail[1], 1);
                        $pdf->Ln();
                    }
                }
            }


            // Details of funding
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col2Width, $colHeight, 'Details of Funding', 1);
            $pdf->Ln();

            if ($funding_details_status == 1) {
                foreach ($funding_details_arr as $funding_detail) {
                    if ($funding_detail[0] == $date[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col2Width, 10, $funding_detail[1], 1);
                        $pdf->Ln();
                    }
                }
            }
        }

        $pdf->Ln();

        $pdf->Output('sldha_form_one.pdf', 'D'); // Output the PDF document
        return redirect()->back();
    }








    function frmTwo($data)
    {


        $pdf = new Fpdf();
        // Define table headers(  add header and data one by one)
        $headers = array(
            'ID',
            'Institution',
            'Health Institution Type',
            'Longitude',
            'Latitude',
            'Health Institution Location',
            'Name of the Health Information System/Digital Health Solution',
            'Health Focus Area',
            'Health System Category',
            'Health system Challenges',
            'Version',
            'Release Year',
            'No of Health Care Workers',
            'No of Health Care Facilities',
            'Overview of Digital Health Implementation',
            'The Primary Purpose of the Solution',
            'Start Date',
            'Current Stage',
            'Summary of the Proposal',
            'Proposed Solution',
            'If existing solutions are available for the same scope, rationale of the proposed solution',
            'What other system do you interoperate with?',
            'What data standards does your digital health project use?',
            'What information security standards does your digital health project use?',
            'Places (category) of Implementation',
            // 'Copyright details',
            // 'Licensing Type',
            // 'Ownership [Person(s) / Organisation(s)]',
            'Link to Code Documentation (optional)',
            'Link to a Demo of the Solution (Optional)',
            'Link to the Solution Wiki Page (Optional)',
            'Technical Details',
            'Nature of the Development',
            'Approximate Cost of Development',
            'Conflicts of Interests',
        );

        // Define status of tables that retrieving data through database
        $owner_status = 0;
        $deliverables_details_status = 0;
        $funding_details_status = 0;
        $developer_details_status = 0;


        // Define table data
        foreach ($data as $col) {
            $date[] = array(
                $col->id,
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
                // $col->copyright_details,
                // $col->licensing_type,
                // $col->ownership,
                $col->code_link,
                $col->demo_link,
                $col->wiki_link,
                $col->project_start_date,
                $col->software_nature,
                $col->development_cost,
                $col->conflicts,
            );

            //getting and set developer details
            $developer_details = DB::table('developer_team')
                ->where('developer_team.form_two_id', '=', $col->id)
                ->get();

            foreach ($developer_details as $result) {

                if (!$developer_details->isEmpty()) {
                    $developer_details_status = 1;
                }
                $other_developer_details[] = array(
                    $result->form_two_id,
                    $result->member_name,
                    $result->member_email
                );
            }

            // getting and set owner details
            $ownership_details = DB::table('form_two_owner_category')
                ->where('form_two_owner_category.form_two_id', '=', $col->id)
                ->get();

            foreach ($ownership_details as $result) {

                if (!$ownership_details->isEmpty()) {
                    $owner_status = 1;
                }
                $ownership_details_arr[] = array(
                    $result->form_two_id,
                    $result->field_value,
                );
            }

            //getting and set deliverable details
            $deliverables_details = DB::table('form_two_deliverables')
                ->where('form_two_deliverables.form_two_id', '=', $col->id)
                ->get();

            foreach ($deliverables_details as $result) {
                if (!$deliverables_details->isEmpty()) {
                    $deliverables_details_status = 1;
                }
                $deliverables_details_arr[] = array(
                    $result->form_two_id,
                    $result->field_value,
                );
            }


            //getting and set funding details
            $funding_details = DB::table('form_two_funding_source')
                ->where('form_two_funding_source.form_two_id', '=', $col->id)
                ->get();

            foreach ($funding_details as $result) {
                if (!$funding_details->isEmpty()) {
                    $funding_details_status = 1;
                }

                $funding_details_arr[] = array(
                    $result->form_two_id,
                    $result->field_value,
                );
            }
        }

        //developer details headers and data put into the array
        $developer_headers = array(
            'ID',
            'Name of the Developer',
            'Contact Number of the Developer',
            'E-mail of the Developer',
            'Principal contact: Name:',
            'Principal contact: Email:'
        );

        foreach ($data as $col1) {
            $developer[] = array(
                $col1->id,
                $col1->developer_name,
                $col1->developer_contact,
                $col1->developer_email,
                $col1->principal_contact,
                $col1->principal_email
            );
        }

        //technical details headers and data put into the array
        $technical_headers = array(
            'ID',
            'Software architecture document',
            'Database structure document',
            'Technical and the interoperability standards used',
            'System security certificates',
        );

        foreach ($data as $col2) {
            $technical_details[] = array(
                $col2->id,
                'The document cannot be displayed in the PDF format.',
                'The document cannot be displayed in the PDF format.',
                'The document cannot be displayed in the PDF format.',
                'The document cannot be displayed in the PDF format.',
                // $col2->software_architecture,
                // $col2->database_structure,
                // $col2->technical_standards,
                // $col2->security_certificates

            );
        }

        //details of piloting

        $pilot_headers = array(
            'ID',
            'Piloting Duration',
            'Institutions where the system is piloted',
        );

        foreach ($data as $col2) {
            $pilot_details[] = array(
                $col2->id,
                $col1->piloting_duration,
                $col1->piloted_institution,
            );
        }
        // copyright details
        $copyright_headers = array(
            'ID',
            'Licensing Type',
            'Ownership [Person(s) / Organisation(s)]',
        );

        foreach ($data as $col) {
            $copyright[] = array(
                $col->id,
                $col->licensing_type,
                $col->ownership,
            );
        }


        //starting to create the pdf
        for ($j = 0; $j < count($data); $j++) {

            //default data ( above details of developer_details )
            $pdf->AddPage('P', 'A4');
            $colWidth = 0;
            $colHeight = 10;
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(50, 30, $headers[1] . ' : ' . $date[$j][1], 0, 1, 1);

            //in this for loop started with '1' because i pass a data that no need of show in pdf and add that to a key value as '0'
            for ($i = 1; $i < count($headers); $i++) {

                $row0 =  $headers[$i] . '            :  ' . $date[$j][$i];

                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row0, 0, strlen($headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row0, strlen($headers[$i]) + 3), 0, 1);
            }

            //developer details
            $pdf->SetFont('Arial', 'U', 14);
            $pdf->Cell(50, $colHeight, 'Details of Developer', 0, 1, 1);

            for ($i = 1; $i < count($developer_headers); $i++) {

                $row1 =   $developer_headers[$i] . '              :   ' . $developer[$j][$i];
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row1, 0, strlen($developer_headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row1, strlen($developer_headers[$i]) + 3), 0, 1);
            }


            // Other developer table
            $col1Width = 50;
            $col2Width = 100;

            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col1Width, $colHeight, 'Other Developer Name', 1);
            $pdf->Cell($col2Width, $colHeight, 'Other Developer Contact Email', 1);
            $pdf->Ln();
            if ($developer_details_status == 1) {
                foreach ($other_developer_details as $other_developer_detail) {
                    if ($other_developer_detail[0] == $developer[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col1Width, 10, $other_developer_detail[1], 1);
                        $pdf->Cell($col2Width, 10, $other_developer_detail[2], 1);
                        $pdf->Ln();
                    }
                }
            }
            // $pdf->Ln();

            // // technical details

            // $pdf->SetFont('Arial', 'U', 14);
            // $pdf->Cell(50, $colHeight, 'Technical Details', 0, 1, 1);

            // for ($i = 1; $i < count($technical_headers); $i++) {

            //     $row2 =   $technical_headers[$i] . '              :   ' . $technical_details[$j][$i];
            //     $pdf->SetFont('Arial', 'B', 12);
            //     $pdf->MultiCell($colWidth, $colHeight, substr($row2, 0, strlen($technical_headers[$i]) + 3), 0, 0);

            //     $pdf->SetFont('Arial', '', 12);
            //     $pdf->MultiCell($colWidth, $colHeight, substr($row2, strlen($technical_headers[$i]) + 3), 0, 1);
            // }

            $pdf->Ln();

            // Details of Piloting
            $pdf->SetFont('Arial', 'U', 14);
            $pdf->Cell(50, $colHeight, 'Details of Piloting', 0, 1, 1);

            for ($i = 1; $i < count($pilot_headers); $i++) {

                $row2 =   $pilot_headers[$i] . '              :   ' . $pilot_details[$j][$i];
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row2, 0, strlen($pilot_headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row2, strlen($pilot_headers[$i]) + 3), 0, 1);
            }

            //copyright details
            $pdf->SetFont('Arial', 'U', 14);
            $pdf->Cell(50, $colHeight, 'Copyright Details', 0, 1, 1);

            for ($i = 1; $i < count($copyright_headers); $i++) {

                $row1 =   $copyright_headers[$i] . '              :   ' . $copyright[$j][$i];
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row1, 0, strlen($copyright_headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row1, strlen($copyright_headers[$i]) + 3), 0, 1);
            }

            // Ownership table
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col2Width, $colHeight, 'Owner Category Details', 1);
            $pdf->Ln();

            if ($owner_status == 1) {
                foreach ($ownership_details_arr as $ownership_detail) {
                    if ($ownership_detail[0] == $developer[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col2Width, 10, $ownership_detail[1], 1);
                        $pdf->Ln();
                    }
                }
            }

            // Deliverables table
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col2Width, $colHeight, 'Details of Deliverables', 1);
            $pdf->Ln();

            if ($deliverables_details_status == 1) {
                foreach ($deliverables_details_arr as $deliverable_detail) {
                    if ($deliverable_detail[0] == $developer[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col2Width, 10, $deliverable_detail[1], 1);
                        $pdf->Ln();
                    }
                }
            }

            // Details of funding
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell($col2Width, $colHeight, 'Details of funding', 1);
            $pdf->Ln();

            if ($funding_details_status == 1) {
                foreach ($funding_details_arr as $funding_detail) {
                    if ($funding_detail[0] == $developer[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell($col2Width, 10, $funding_detail[1], 1);
                        $pdf->Ln();
                    }
                }
            }

            // $pdf->Ln();
        }

        $pdf->Ln();

        $pdf->Output('sldha_form_two.pdf', 'D'); // Output the PDF document
        return redirect()->back();

    }









    function frmThree($data)
    {
        $pdf = new Fpdf();
        // Define table headers(  add header and data one by one)
        $headers = array(
            'ID',
            'Institution',
            'Health Institution Type',
            'Longitude',
            'Latitude',
            'Health Institution Location',
            'Name of the Health Information System/Digital Health Solution',
            'Health Focus Area',
            'Health System Category',
            'Health System Challenges',
            'Version',
            'Release Year',
            'No of Health Care Workers',
            'No of Health Care Facilities',
            // 'Overview of digital health Implementation',
            // 'The primary purpose of the solution',
            // 'Start date',
            // 'Current stage',
            // 'Summary of the proposal',
            // 'Proposed Solution',
            // 'If existing solutions are available for the same scope, rationale of the proposed solution',
            // 'What other system do you interoperate with?',
            // 'What data standards does your digital health project use?',
            // 'What information security standards does your digital health project use?',
            // 'Places (category) of Implementation',
            // 'Copyright details',
            // 'Licensing Type',
            // 'Ownership [Person(s) / Organisation(s)]',
            // 'Link to code documentation (optional)',
            // 'Link to a demo of the solution (Optional)',
            // 'Link to the solution wiki page (Optional)',
            // 'Technical Details',
            // 'Nature of the development',
            // 'Approximate cost of development',
            // 'Conflicts of interests',
        );

        // Define table data
        foreach ($data as $col) {
            $date[] = array(
                $col->id,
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
                // $col->main_scope,
                // $col->primary_purpose,
                // $col->project_start_date,
                // $col->current_stage,
                // $col->proposal_intervention,
                // $col->proposed_solution,
                // $col->rationale_of_proposed_solution,
                // $col->other_systems,
                // $col->data_standards,
                // $col->security_standards,
                // $col->implementation_place,
                // $col->copyright_details,
                // $col->licensing_type,
                // $col->ownership,
                // $col->code_link,
                // $col->demo_link,
                // $col->wiki_link,
                // $col->project_start_date,
                // $col->software_nature,
                // $col->development_cost,
                // $col->conflicts,
            );


            //getting and set funding details
            $implemented_places = DB::table('form_three_implemented_place')
                ->where('form_three_implemented_place.form_three_id', '=', $col->id)
                ->get();

            foreach ($implemented_places as $result) {
                if (!$implemented_places->isEmpty()) {
                    $implemented_places_status = 1;
                }

                $implemented_places_arr[] = array(
                    $result->form_three_id,
                    $result->implemented_places,
                );
            }
        }




        //starting to create the pdf
        for ($j = 0; $j < count($data); $j++) {

            //default data ( above details of developer_details )
            $pdf->AddPage('P', 'A4');
            $colWidth = 0;
            $colHeight = 10;
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->Cell(50, 30, $headers[1] . ' : ' . $date[$j][1], 0, 1, 1);

            //in this for loop started with '1' because i pass a data that no need of show in pdf and add that to a key value as '0'
            for ($i = 1; $i < count($headers); $i++) {

                $row0 =  $headers[$i] . '            :  ' . $date[$j][$i];

                $pdf->SetFont('Arial', 'B', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row0, 0, strlen($headers[$i]) + 3), 0, 0);

                $pdf->SetFont('Arial', '', 12);
                $pdf->MultiCell($colWidth, $colHeight, substr($row0, strlen($headers[$i]) + 3), 0, 1);
            }

            $pdf->Ln();

            // Details of implemented places
            $pdf->ln();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(100, $colHeight, 'Implemented Places', 1);
            $pdf->Ln();

            if ($implemented_places_status == 1) {
                foreach ($implemented_places_arr as $implemented_place) {
                    if ($implemented_place[0] == $date[$j][0]) {
                        $pdf->SetFont('Arial', '', 12);
                        $pdf->Cell(100, 10, $implemented_place[1], 1);
                        $pdf->Ln();
                    }
                }
            }
        }

        $pdf->Ln();

        $pdf->Output('sldha_form_three.pdf', 'D'); // Output the PDF document
        return redirect()->back();

    }
}
