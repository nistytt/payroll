<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <style>
        * {
            box-sizing: inherit;
        }
        html {
            box-sizing: border-box;
        }
        html,
        body {
            margin: 0;
            padding: 0;
        }
        ._textRight,
        ._table ._textRight {
            text-align: right;
        }
        ._report {
            padding: 0 20px;
            color: #333;
            font-family: Arial, Helvetica, sans-serif;
        }
        ._header,
        ._footer {
            padding: 0 20px;
        }
        ._footer {
            font-size: 10px;
            text-align: right;
        }
        ._table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
        }
        ._table td,
        ._table th {
            text-align: left;
            vertical-align: top;
        }
        ._table td {
            font-weight: normal;
        }
        ._table th {
            font-weight: bold;
        }
        ._headerTable,
        ._headerTable th,
        ._headerTable td {
            font-size: 9px;
        }
        ._itemsTable {
            font-size: 10px;
        }
        ._itemsTable th,
        ._itemsTable td {
            padding: 5px;
            border: 1px solid #555;
        }
        ._footerTable {
            margin-top: 30px;
            table-layout: fixed;
        }
        ._footerTable th,
        ._footerTable td {
            width: 20%;
            text-align: center;
        }
        ._infoTable th,
        ._infoTable td {
            font-size: 10px;
        }
        ._notes {
            margin: 20px 0;
        }
        table, th, td {
            border: 0.5px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
    @foreach ($data as $item)
        @php
            $office = explode('-',$item->employee_master->office->emp_office_name);
            $office = end($office);
        @endphp
    <div class="_report">
        <div align="center" >
            <img  src="./images/logo_pdf.png" width="150" alt="">
            <!-- <img src="https://sujanix.com/images/logo.png" width="150" alt="" style="background-color: #984612"> -->
            <h2 align="center">Pay Slip For The Month of {{ $item->emp_paymonth }},{{ Request::get('pay_year') }}</h2>
        </div>
        <table class="_table" >
            <thead>
                <tr>
                    <th width= "10%">Namee:</th>
                    <td width= "30%">{{ $item->employee_master->emp_name ?? null}}</td>
                    <th width= "10%">Bank Name:</th>
                    <td width= "30%">{{ $item->employee_master->emp_bank_branch_name ?? null}}</td>
                </tr>
                <tr>
                    <th>Employee Payroll Code:</th>
                    <td>{{ $item->employee_master->employee_uniq_id ?? null}}</td>
                    <th>Bank Account No.:</th>
                    <td>{{ $item->employee_master->emp_bank_acc_number ?? null}}</td>
                </tr>
                <tr>
                    <th>Joining Date:</th>
                    <td>{{ date('d-m-Y',strtotime(str_replace("/","-",$item->employee_master->emp_doj))) ?? null}}</td>
                    <th>EPF/UAN:</th>
                    <td>{{ $item->employee_master->emp_uan_no  ?? null }}</td>
                </tr>
                <tr>
                    <th>Designation:</th>
                    <td>{{ $item->employee_master->designation->desig_name ?? null}}</td>
                    <th>ESI/Mediclaim  No:</th>
                    <td>{{ $item->employee_master->emp_esic_no ?? null}}</td>
                </tr>
                <tr>
                    <th>Location:</th>
                    <td>{{ $office ?? null}}</td>
                    <th>Aadhar Card No:</th>
					<?php //preg_replace('~[+\d-](?=[\d-]{4})~', '*' ,$item->employee_master->emp_aadhar_number ) ?>
                    <td>{{ $item->employee_master->emp_aadhar_number ?? null}}</td>
                </tr>
                <tr>
                    <th> Working Days:</th>
                    <td>{{ $item->emp_no_days_present ?? null}}</td>
                    {{-- <th>Aadhar Card No:</th>
                    <td>{{ $item->employee_master->emp_aadhar_number ?? null}}</td> --}}
                </tr>
            </thead>
        </table>
        <br><br>

        <table class="_table" >
            <thead>
                <tr>
                    <th width="">Earnings</th>
                    <th width="18%">Amount (Rs)</th>
                    <th width="">Employee Deductions</th>
                    <th width="18%">Amount (Rs)</th>
                    <th width="">Employer Contributions</th>
                    <th width="18%">Amount (Rs)</th>
                </tr>
            </thead>
            <tbody>
                {{-- deduction , contribution --}}
                <tr>
                    <td>Basic:</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',2)->first()->value ?? 0}}</td>
                    <td>EPF</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',8)->first()->value ?? 0}}</td>
                    <td>EPF</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',12)->first()->value ?? 0}}</td>
                </tr>
                <tr>
                    <td>HRA:</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',3)->first()->value ?? 0}}</td>
                    <td>ESI/Mediclaim:</td>
                    <td>₹ {{ (float)$item->process_comp->where('comp_id',9)->first()->value + (float)$item->process_comp->where('comp_id',10)->first()->value ?? 0}}</td>
                    <td>ESI/Mediclaim:</td>
                    <td>₹ {{ (float)$item->process_comp->where('comp_id',13)->first()->value + (float)$item->process_comp->where('comp_id',14)->first()->value ?? 0}}</td>
                </tr>
                <tr>
                    <td>Conveyance:</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',4)->first()->value ?? 0}}</td>
                    <td>P Tx/Deduction:</td>
                    <td>₹ {{ (float)$item->process_comp->where('comp_id',19)->first()->value ?? 0}}</td>
                    <td>Bonus Accumulated:</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',15)->first()->value ?? 0}}</td>
                </tr>
                <tr>
                    <td>Medical Allowance:</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',5)->first()->value ?? 0}}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Other Allowance:</td>
                    <td>₹ 0</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                
                <tr>
                    <td>Special Allowance:</td>
                    <td>₹ {{ $item->process_comp->where('comp_id',6)->first()->value ?? 0}}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <!-- {{ preg_replace('~[+\d-](?=[\d-]{4})~', '*' ,$item->employee_master->emp_aadhar_number ) ?? null}} -->
                <tr>
                    <th>Gross Amount:</th>
                    <th>₹ {{ $total_gross = $item->process_comp->where('comp_id',2)->first()->value + $item->process_comp->where('comp_id',3)->first()->value + $item->process_comp->where('comp_id',4)->first()->value + $item->process_comp->where('comp_id',5)->first()->value + $item->process_comp->where('comp_id',6)->first()->value ?? 0}}</th>
                    <th>Total Deduction:</th>
                    <th>₹ {{ $total_dedc = $item->process_comp->where('comp_id',8)->first()->value +
                            (float)$item->process_comp->where('comp_id',9)->first()->value +
                            (float)$item->process_comp->where('comp_id',10)->first()->value +
                            (float)$item->process_comp->where('comp_id',19)->first()->value ?? 0
                            }}
                    </th>
                    <th>Total Contribution:</th>
                    <th>₹ {{ $item->process_comp->where('comp_id',12)->first()->value +
                            (float)$item->process_comp->where('comp_id',13)->first()->value + 
                            (float)$item->process_comp->where('comp_id',14)->first()->value +
                            $item->process_comp->where('comp_id',15)->first()->value ?? 0
                            }}
                    </th>
                </tr>
                <tr>
                    <td>Travel Allowance</td>
                    <td>₹ {{ $total_tr_al = $item->process_comp->where('comp_id',18)->first()->value ?? 0}}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Food Allowance (if any):</td>
                    <td>₹ {{ $total_fo_al = $item->process_comp->where('comp_id',17)->first()->value ?? 0}}</td>
                    <td>Other Deduction (if any):</td>
                    <td>₹ 0</td>
                    <th>Net Pay:</th>
                    <th>{{
                        ($total_gross - $total_dedc) + ($total_tr_al + $total_fo_al) - 0
                    }}</th>
                    <!--<th>₹ {{ ($item->process_comp->where('comp_id',2)->first()->value + 
                    $item->process_comp->where('comp_id',3)->first()->value + 
                    $item->process_comp->where('comp_id',4)->first()->value + 
                    $item->process_comp->where('comp_id',5)->first()->value + 
                    $item->process_comp->where('comp_id',6)->first()->value ) -
                    ($item->process_comp->where('comp_id',8)->first()->value +
                            (float)$item->process_comp->where('comp_id',9)->first()->value +
                            (float)$item->process_comp->where('comp_id',10)->first()->value +
                            (float)$item->process_comp->where('comp_id',19)->first()->value ?? 0)
                    }}</th>-->
                </tr>
            </tbody>
        </table>
         <h4></h4> </h4>  <hr>
        <p align="center">This is a system generated pay slip and does not require signature</p> <hr>
        <h4 align="center">Sujanix Pvt Ltd </h4>
        <p align="center">60 Gold Park Rajdanga, Kasba, Kolkata – 700107. E-Mail: wbsbinfo@gmail.com </p>
    </div>
    <div style="height: 80px"></div>
    @endforeach
</body>
</html>