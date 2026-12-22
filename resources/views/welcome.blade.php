<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Workshop#HTML-FORM</title>

    <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">
</head>

<body>

    <form action="#" method="get" class="form-card">

        <table class="form-table">

            <thead>
                <tr>
                    <th colspan="2">
                        <h1>Workshop#HTML-FORM</h1>
                        <p>กรุณากรอกข้อมูลส่วนตัว</p>
                    </th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td><label for="fname">ชื่อ</label></td>
                    <td><input type="text" id="fname" name="fname"></td>
                </tr>

                <tr>
                    <td><label for="lname">สกุล</label></td>
                    <td><input type="text" id="lname" name="lname"></td>
                </tr>

                <tr>
                    <td><label for="bday">วัน/เดือน/ปีเกิด</label></td>
                    <td><input type="date" id="bday" name="bday"></td>
                </tr>

                <tr>
                    <td><label for="age">อายุ</label></td>
                    <td><input type="number" id="age" name="age"></td>
                </tr>

                <tr>
                    <td>เพศ</td>
                    <td>
                        <label>
                            <input type="radio" name="gender" value="male"> ชาย
                        </label>

                        <label>
                            <input type="radio" name="gender" value="female"> หญิง
                        </label>
                    </td>
                </tr>

                <tr>
                    <td><label for="image">รูป</label></td>
                    <td><input type="file" id="image" name="image"></td>
                </tr>

                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td>
                        <textarea id="address" name="address" rows="5"></textarea>
                    </td>
                </tr>

                <tr>
                    <td><label for="color">สีที่ชอบ</label></td>
                    <td>
                        <select id="color" name="color">
                            <option value="red">แดง</option>
                            <option value="green">เขียว</option>
                            <option value="blue">น้ำเงิน</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <label>
                            <input type="radio" name="music" value="1"> เพื่อชีวิต
                        </label>

                        <label>
                            <input type="radio" name="music" value="2"> ลูกทุ่ง
                        </label>

                        <label>
                            <input type="radio" name="music" value="3"> อื่นๆ
                        </label>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="consent">
                        <label>
                            <input type="checkbox" name="consent" value="yes">
                            ยินยอมให้เก็บข้อมูล
                        </label>
                    </td>
                </tr>

                <tr>
                    <td colspan="2" class="form-actions">
                        <input type="reset" value="Reset">
                        <input type="submit" value="Submit">
                    </td>
                </tr>

            </tbody>
        </table>

    </form>

</body>
</html>
