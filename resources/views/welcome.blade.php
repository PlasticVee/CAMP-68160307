<!DOCTYPE html>
<html>
    <head>
        <title>Workshop#HTML-FORM</title>
        <link rel="stylesheet" href="{{ asset('css/mycss.css') }}" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
        <body>
            <form action="#" method="get">
                <table>
                    <thead>
                        <tr>
                            <th cosplan="2">
                                <h1>Workshop#HTML-FORM</h1>
                            </th>
                        </tr>
                    </thead>
            <table>
                <tr>
                    <td>ชื่อ</td>
                    <td>
                    <input type="text" name="fname" />
                </td>
                </tr>
                <tr>
                    <td>สกุล</td>
                    <td>
                    <input type="text" name="lname" />
                </td>
                </tr>
                <tr>
                    <td>วัน/เดือน/ปีเกิด</td>
                    <td>
                    <input type="date" name="bday" />
                </td>
                </tr>
                <tr>
                    <td>อายุ</td>
                    <td>
                    <input type="number" name="age" />
                </td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" name="gender" value="male"> ชาย
                        <input type="radio" name="gender" value="female"> หญิง
                    </td>
                </tr>
                <tr>
                    <td>รูป</td>
                    <td>
                        <input type="file" name="image" />
                    </td>
                </tr>
                <tr>
                    <td>ที่อยู่</td>
                    <td>
                        <textarea name="address" rows="6" cols="30"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select name="color">
                            <option value="red">แดง</option>
                            <option value="green">เขียว</option>
                            <option value="blue">น้ำเงิน</option>
                    </td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                    <input type="radio" radio name="music" value="1"> เพื่อชีวิต
                    <input type="radio" radio name="music" value="2"> ลูกทุ่ง
                    <input type="radio" radio name="music" value="3"> อื่นๆ
                    </td>
                </tr>
                <tr>
                    <td>
                    </br>
                        <input type="checkbox" name="consent" value="yes"> ยินยอมให้เก็บข้อมูล
                    </td>
                </tr>
                <tr>
                        <td></br><input type="reset" value="Reset" /></td>
                        <td></br><input type="submit" value="Submit" /></td>
                </tr>
            </table>
        </body>
    </html>

