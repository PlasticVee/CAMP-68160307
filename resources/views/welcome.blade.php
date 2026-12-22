
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Workshop#HTML-FORM</title>

    <!-- เรียกใช้ CSS โดยไม่ผ่าน Vite -->
    <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">
</head>

<body>

    <main class="page-container">

        <form action="#" method="get" class="form-card">

            <!-- Header -->
            <header class="form-header">
                <h1>Workshop#HTML-FORM</h1>
                <p>กรุณากรอกข้อมูลส่วนตัว</p>
            </header>

            <!-- Form Fields -->
            <div class="form-fields">

                <!-- ชื่อ -->
                <div class="form-row">
                    <label for="fname">ชื่อ</label>
                    <input type="text" id="fname" name="fname">
                </div>

                <!-- สกุล -->
                <div class="form-row">
                    <label for="lname">สกุล</label>
                    <input type="text" id="lname" name="lname">
                </div>

                <!-- วันเกิด -->
                <div class="form-row">
                    <label for="bday">วัน/เดือน/ปีเกิด</label>
                    <input type="date" id="bday" name="bday">
                </div>

                <!-- อายุ -->
                <div class="form-row">
                    <label for="age">อายุ</label>
                    <input type="number" id="age" name="age" min="0">
                </div>

                <!-- เพศ -->
                <div class="form-row">
                    <span class="field-label">เพศ</span>

                    <div class="choice-group">
                        <label class="choice">
                            <input type="radio" name="gender" value="male">
                            ชาย
                        </label>

                        <label class="choice">
                            <input type="radio" name="gender" value="female">
                            หญิง
                        </label>
                    </div>
                </div>

                <!-- รูป -->
                <div class="form-row">
                    <label for="image">รูป</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>

                <!-- ที่อยู่ -->
                <div class="form-row">
                    <label for="address">ที่อยู่</label>
                    <textarea id="address" name="address" rows="5"></textarea>
                </div>

                <!-- สีที่ชอบ -->
                <div class="form-row">
                    <label for="color">สีที่ชอบ</label>

                    <select id="color" name="color">
                        <option value="red">แดง</option>
                        <option value="green">เขียว</option>
                        <option value="blue">น้ำเงิน</option>
                    </select>
                </div>

                <!-- แนวเพลง -->
                <div class="form-row">
                    <span class="field-label">แนวเพลงที่ชอบ</span>

                    <div class="choice-group">
                        <label class="choice">
                            <input type="radio" name="music" value="1">
                            เพื่อชีวิต
                        </label>

                        <label class="choice">
                            <input type="radio" name="music" value="2">
                            ลูกทุ่ง
                        </label>

                        <label class="choice">
                            <input type="radio" name="music" value="3">
                            อื่นๆ
                        </label>
                    </div>
                </div>

                <!-- ยินยอม -->
                <div class="consent-row">
                    <label class="choice">
                        <input type="checkbox" name="consent" value="yes">
                        ยินยอมให้เก็บข้อมูล
                    </label>
                </div>

            </div>

            <!-- Buttons -->
            <div class="form-actions">
                <input type="reset" value="Reset" class="btn btn-reset">
                <input type="submit" value="Submit" class="btn btn-submit">
            </div>

        </form>

    </main>

</body>
</html>
