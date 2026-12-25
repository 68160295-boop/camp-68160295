<!DOCTYPE html>
<html lang="en">
<head>
    <title> Worshop #HTML - FROM</title>
    <link rel="stylesheet" href="{{ asset('asset/mystyle.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Workshop #HTML - FORM</h1>

    <form>

        <table>
            <tr>
                <td>ชื่อ</td>
                <td>
                    <input type="text" name="firstname">
                </td>
            </tr>

            <tr>
                <td>สกุล</td>
                <td>
                    <input type="text" name="lastname">
                </td>
            </tr>

            <tr>
                <td>วัน/เดือน/ปีเกิด</td>
                <td>
                    <input type="date" name="birthday">
                </td>
            </tr>

            <tr>
                <td>อายุ</td>
                <td>
                    <input type="number" name="age">
                </td>
            </tr>

            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender" value="ชาย">ชาย
                    <input type="radio" name="gender" value="หญิง">หญิง
                </td>
            </tr>

            <tr>
                <td>รูป</td>
                <td>
                    <input type="file" name="picture">
                </td>
            </tr>

            <tr>
                <td>ที่อยู่</td>
                <td>
                    <textarea name="address"></textarea>
                </td>
            </tr>

            <tr>
                <td>สีที่ชอบ</td>
                <td>
                    <select name="color">
                        <option value="สีแดง">สีแดง</option>
                        <option value="สีเขียว">สีเขียว</option>
                        <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                        <option value="สีดำ">สีดำ</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" name="music" value="เพื่อชีวิต">เพื่อชีวิต
                    <input type="radio" name="music" value="ลูกทุ่ง">ลูกทุ่ง
                    <input type="radio" name="music" value="อื่นๆ">อื่นๆ
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <input type="checkbox" name="confirm" value="yes">
                    ยินยอมให้เก็บข้อมูล
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <br><br>
                    <input type="reset" value="Reset">
                    <input type="submit" value="Submit"
                           style="margin-left: 110px;">
                </td>
            </tr>
    <style>
    body {
        font-family: Arial, sans-serif;

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        min-height: 100vh;
        margin: 0;
    }

    h1 {
        text-align: center;
    }

    table {
        border-spacing: 10px;
    }

    td:first-child {
        width: 105px;
    }

    input[type="text"],
    input[type="number"] {
        width: 160px;
    }

    textarea {
        width: 195px;
        height: 120px;
    }
</style>

        </table>

    </form>

</body>
</html>
