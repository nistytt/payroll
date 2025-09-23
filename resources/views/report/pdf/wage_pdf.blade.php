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
        .center{
            align:center;
        }
    </style>
</head>
<body>
    @foreach ($data as $item)
        @php
            $place =explode('-',str_replace(' ', '-', $item->office->emp_office_name));
            $place = end($place);
        @endphp
    <div class="_report">
        
        <table class="_table">
            <thead >
                <tr style="border: none" >
                    <th align="center"></th>
                </tr>
                <tr style="border: none" >
                    <td align="center">FORM XIV</td>
                </tr>
                <tr style="border: none" >
                    <td align="center">[ SEE RULE 76 ]</td>
                </tr>
                <tr style="border: none" >
                    <th align="center"><h2 >EMPLOYMENT CARD</h2></th>
                </tr>
                <tr style="border: none" >
                    <th align="center"></th>
                </tr>
            </thead>
        </table>
        <br><br>

        <table class="_table">
            <thead>
                <tr>
                    



                    <td width="50%" style="padding: 5px">
                        <br>
                        <strong>Name and address of contractor:</strong> <br> <br>
                        Sujanix Private Ltd    <br>
                        No 128, Gold Park, Rajdanga, Kasba,<br>
                        Kolkata - 700 107  <br> <br>
                                                
                        Unit 301-303, Oxford Towers, #139,<br>
                        HAL Airport Road, Bangaluru - 560 008<br><br>
                    </td>
                    <td width="50%">
                        <br>
                        <strong>Name and address of establishment in/under which contract is carried on:</strong> <br><br>
                        West Bengal State Electicity Distribution Co. Ltd {{ $place }}
                    </td>
                </tr>
            </thead>
        </table>

        <br><br>
        <table class="_table">
            <thead>
                <tr>
                    <td width="50%">
                        <br>
                        <strong>Nature of work and location of work:</strong> <br> <br>
                        Meter Reading and Billing of Medium and Low Voltage Domestic and Commercial Consumers, 
                        Blue Card Entry and others at {{ $place }}
                    </td>
                    <td width="50%">
                        <br>
                        <strong>Name and address of principal employer:</strong> <br> <br>
                        Station Manager, West Bengal State Electicity Distribution Co. Ltd, Customer Care Center -{{ $place }}
                    </td>
                </tr>
            </thead>
        </table>

        <br><br>
        <table class="_table">
            <tbody>
                <tr>
                    <td width="50%"> Name of the workman: </td>
                    <td width="50%"> {{  $item->emp_name ?? null}} </td>
                </tr>
                <tr>
                    <td> Employee Code:	 </td>
                    <td> {{ $item->emp_code  ?? null}}</td>
                </tr>
                <tr>
                    <td> Nature of employment/designation:	 </td>
                    <td> {{ $item->designation->desig_name ?? null}}</td>
                </tr>
                <tr>
                    <td> Date of joining: </td>
                    <td> {{ $item->emp_doj ?? null}}</td>
                </tr>
                <tr>
                    <td> DOB: </td>
                    <td> {{ $item->emp_dob ?? null}}</td>
                </tr>
                <tr>
                    <td> UAN No: </td>
                    <td> {{ $item->emp_uan_no ?? null}}</td>
                </tr>
                <tr>
                    <td> ESIC No: </td>
                    <td> {{ $item->emp_esic_no ?? null}}</td>
                </tr>
            </tbody>
        </table>
        <br><br><br>
        <table class="_table">
            <tbody>
                <tr><td style="border: none;height:80px"></td><td style="border: none"></td></tr>
                <tr><td style="border: none"></td>
                    <td align="right" style="border: none"> 
                        -------------------------------------------------------------------------------------------
                    </td>
                </tr>
                <tr><th style="border: none"></th><th align="center" style="border: none;">
                    @for ($i = 0; $i < 40; $i++) &nbsp; @endfor Signature of Contractor  
                    </th>
                </tr>
            </tbody>
        </table>
    </div>
    <div style="height: 100px"></div>

    @endforeach
</body>
</html>