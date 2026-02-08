<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 40px 0;
            color: #333;
            line-height: 1.5;
            background-color: #e0e0e0;
        }

        .container {
            background-color: white;
            width: 850px;
            margin: 0 auto;
            min-height: 1100px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .header {
            background-color: #005696;
            color: white;
            padding: 30px;
            display: flex;
            align-items: center;
        }

        .profile-img {
            width: 178px;
            height: 220px;
            background-color: #ddd;
            margin-right: 20px;
            object-fit: cover;
        }

        .header-info h1 {
            margin: 0;
            font-size: 42px;
            font-weight: normal;
        }

        .header-info h2 {
            margin: 5px 0 30px 0;
            font-size: 20px;
            font-weight: normal;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            font-size: 13px;
            gap: 5px 40px;
        }

        .contact-grid p {
            margin: 0;
        }

        .label {
            font-weight: bold;
            margin-right: 5px;
        }

        .main-content {
            padding: 40px;
        }

        .summary {
            margin-bottom: 30px;
            font-size: 15px;
        }

        .section-title {
            color: #005696;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .section-divider {
            border-top: 2px solid #333;
            margin-bottom: 15px;
        }

        .row {
            display: flex;
            margin-bottom: 20px;
        }

        .date-col {
            width: 150px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .info-col {
            flex-grow: 1;
        }

        .info-col h3 {
            margin: 0;
            font-size: 16px;
        }

        .info-col i {
            display: block;
            margin-bottom: 5px;
        }

        ul {
            margin: 5px 0;
            padding-left: 20px;
        }

        .skills-list {
            list-style: disc;
            columns: 2;
        }
    </style>
</head>

<body>
    @php
        //personal information
        $name = "Jayby Bautista";
        $job_role = "UI Designer";
        $phone = "09369359310";
        $email = "jaybybautista1430@gmail.com";
        $linkedin = "https://www.linkedin.com/in/jayby-bautista-300174339/";
        $gitlab = "https://gitlab.com/jaybybautista1430";
        $address = "Alipangpang, Pozorrubio, Pangasinan";
        $dob = "30 September 2004";
        $gender = "Male";
        $nationality = "Filipino";
        $age = 21;
        $translation = "";
        $transNum = "";

        if ($age == 21) {
            $translation = "Edad";
            $transNum = "Dalawampu't Isa";
        } elseif ($age == 22) {
            $translation = "Tawen";
            $transNum = "Duapulo ket dua";
        }
        elseif ($age == 23) {
            $translation = "Tawen";
            $transNum = "Duapulo ket tallo";
        }
        elseif ($age >= 24) {
            $translation = "Edad";
        }


        //education
        $hsyear = "2017-2023";
        $hsname = "Benigno V. Aldana National High School";
        $hsgrade = "96%";
        $uniyear = "2023-2027";
        $uniname = "Pangasinan State University - Urdaneta City Campus";
        $unispec = "Web and Mobile Technologies";
        $unigrade = "NA";

        //experience
        $expYear = "NA";
        $expPosition = "NA";
        $expAddress = "NA";
        $expDesc = "NA";

        $desc = "I am a passionate and creative individual with a keen interest in technology, design, and innovation. With a commitment to continuous learning and problem-solving, I enjoy turning ideas into reality while staying curious and adaptable.";

        //skills
        $skills = ["Java", "HTML, CSS (Bootstrap)", "Javascript", "C#", "PHP", "Dart (Flutter), SQLite", "SQL", "Figma, Canva"];
    @endphp



    <div class="container">
        <header class="header">
            <div class="profile-img">
                <img src="photo.jpg" width="140" height="220">
            </div>
            <div class="header-info">
                <h1>{{ $name }}</h1>
                <h2>{{ $job_role }}</h2>

                <div class="contact-grid">
                    <div><span class="label">Phone:</span> {{ $phone }}</div>
                    <div><span class="label">Address:</span> {{ $address }}</div>
                    <div><span class="label">Email:</span> {{ $email }}</div>
                    <div><span class="label">Date of birth:</span> {{ $dob }}</div>
                    <div><span class="label">LinkedIn:</span> {{ $linkedin }}</div>
                    <div><span class="label">Gender:</span> {{ $gender }}</div>
                    <div><span class="label">Age:</span> {{ $age }} ({{$transNum}} / {{$translation }})</div>
                    <div><span class="label">GitLab:</span> {{ $gitlab }}</div>
                    <div><span class="label">Nationality:</span> {{ $nationality }}</div>
                </div>
            </div>
        </header>

        <div class="main-content">
            <p class="summary">{{ $desc }}</p>

            <div class="section-title">Education</div>
            <div class="section-divider"></div>

            <div class="row">
                <div class="date-col">{{ $uniyear }}</div>
                <div class="info-col">
                    <h3>Bachelor of Science in Information Technology</h3>
                    <i>{{ $uniname }}</i>
                    <p>Specialization: {{ $unispec }}</p>
                </div>
            </div>

            <div class="row">
                <div class="date-col">{{ $hsyear }}</div>
                <div class="info-col">
                    <h3>High School Diploma</h3>
                    <i>{{ $hsname }}</i>
                    <p>Grade: {{ $hsgrade }}</p>
                </div>
            </div>

            <div class="section-title">Skills</div>
            <div class="section-divider"></div>

            <div class="row">
                <div class="date-col"></div>
                <div class="info-col">
                    <ul class="skills-list">
                        @foreach ($skills as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
