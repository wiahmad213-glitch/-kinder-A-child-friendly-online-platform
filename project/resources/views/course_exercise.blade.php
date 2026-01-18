@extends('layouts.main')
@push('css')
    <style>
        #game-container {
            background-color: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 15px #ddd;
            max-width: 500px;
            margin: 0 auto;
        }

        #target-word {
            font-size: 3em;
            color: #ff6b6b;
            margin: 20px 0;
            text-transform: capitalize;
        }

        #mic-button {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 15px 30px;
            font-size: 1.2em;
            border-radius: 50px;
            cursor: pointer;
            margin: 20px 0;
            transition: all 0.3s;
        }

        #mic-button.listening {
            background-color: #f44336;
            animation: pulse 1.5s infinite;
        }

        #result {
            font-size: 1.5em;
            min-height: 2em;
            margin: 20px 0;
        }

        #score {
            font-size: 1.2em;
            margin-top: 20px;
        }

        .phonetic-hint {
            color: #666;
            font-size: 0.8em;
            margin-top: -15px;
            margin-bottom: 20px;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .emoji {
            font-size: 2em;
        }

        .progress-container {
            width: 100%;
            background-color: #f1f1f1;
            border-radius: 10px;
            margin: 20px 0;
        }

        .progress-bar {
            height: 20px;
            border-radius: 10px;
            background-color: #4CAF50;
            width: 0%;
            transition: width 0.5s;
        }


        .listen input {
            padding: 10px;
            font-size: 18px;
            width: 80%;
            margin: 10px 0;
        }

        .listen button {
            padding: 10px 20px;
            font-size: 18px;
            cursor: pointer;
            margin: 5px;
            border: none;
            border-radius: 8px;
            background-color: #00796b;
            color: white;
        }

        .listen .result {
            margin-top: 15px;
            font-size: 20px;
        }
    </style>
@endpush
@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">Course NAme</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('courses') }}">Courses</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page"><a class="text-white"
                            href="{{ route('course', $ex->Level->Course->id) }}">{{ $ex->Level->Course->title }}</a></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-xxl py-3" id="questionDiv">
        <div class="container">
            <div class="d-flex justify-content-center">
                <div class="w-50 d-flex justify-content-between">
                    <h4>{{ $ex->Level->Course->title }}</h4>
                    <h4>Level: {{ $ex->Level->level }}</h4>
                    <h4>Exercise: {{ $ex->number }}</h4>
                </div>
            </div>
            <div class="text-center mt-3" id="startExBtn">
                @if (!empty($count_ex))
                    <h4>Ex <span>{{ $child_count_ex + 1 }}</span> / <span>{{ $count_ex }}</span></h4>
                @else
                    <a href="{{ route('course.getExercise', ['id' => $ex->id]) }}" class="btn btn-primary">Start
                        Exerceise</a>
                @endif
            </div>
        </div>
    </div>

    @isset($exercise)
        @php
            $data = $exercise->Content;
            $model = class_basename(get_class($exercise->Content()->getRelated())) ?? null;
        @endphp
        <div class="container-xxl py-3" id="questionDiv">
            <div class="container">
                {{-- choice --}}
                @if ($model == 'ChoiceExercise')
                    <div class="my-0 p-0">
                        <div class="bg-light rounded">
                            <div class="row align-items-center g-0 ">
                                <div class="col-lg-6">
                                    <div class="p-1 px-5">
                                        <p style="font-size: 24px">{{ $data->question }}</p>
                                        @php
                                            $choices = explode('&', $data->choices);
                                        @endphp
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="btn-group row radioBtn">
                                                    @foreach ($choices as $c)
                                                        <div class="col-md-6 mb-2">
                                                            <a class="w-100 btn btn-primary notActiveBtn"
                                                                data-toggle="ex-choice" data-title="{{ $c }}">
                                                                @if ($data->choice_types == 'images')
                                                                    <img class=" img-fluid rounded"
                                                                        style="height: 100px; width: 100px;"
                                                                        src="/images/exercises/{{ $c }}">
                                                                @else
                                                                    {{ $c }}
                                                                @endif
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @if ($count_ex == $child_count_ex + 1)
                                                    <div class="d-flex justify-content-center w-100 mt-3">
                                                        <a class="btn btn-primary btn-sm rounded-pill Confirm-Answer"
                                                            href="{{ route('course.getExercise', ['id' => $ex->id]) }}"
                                                            style="display: none">Finish Exercise</a>
                                                    </div>
                                                @else
                                                    <div class="d-flex justify-content-center w-100 mt-3">
                                                        <a class="btn btn-primary btn-sm rounded-pill Confirm-Answer"
                                                            href="{{ route('course.getExercise', ['id' => $ex->id]) }}"
                                                            style="display: none">Confirm Answer</a>
                                                    </div>
                                                @endif
                                                <input type="hidden" name="ex-choice-answer" id="ex-choice">
                                            </div>
                                            @push('js')
                                                <script>
                                                    $('.radioBtn a').on('click', function() {
                                                        var sel = $(this).data('title');
                                                        var tog = $(this).data('toggle');
                                                        $('#' + tog).prop('value', sel);
                                                        $('.' + 'Confirm-Answer').show();

                                                        $('a[data-toggle="' + tog + '"]').not('[data-title="' + sel + '"]').removeClass('ActiveBtn').addClass(
                                                            'notActiveBtn');
                                                        $('a[data-toggle="' + tog + '"][data-title="' + sel + '"]').removeClass('notActiveBtn').addClass(
                                                            'ActiveBtn');
                                                    })
                                                </script>

                                                <script>
                                                    $(document).ready(function() {
                                                        let corrcet = '{{ $data->correct_answer }}';
                                                        let answer = null;
                                                        let id = '{{ $exercise->id }}'
                                                        let ex_id = '{{ $ex->id }}'
                                                        $('.Confirm-Answer').click(function(event) {
                                                            event.preventDefault();

                                                            if (corrcet == $('#ex-choice').val()) {
                                                                Swal.fire({
                                                                    position: "top",
                                                                    text: "true answer",
                                                                    showConfirmButton: false,
                                                                    timer: 1500
                                                                });
                                                                answer = 1;
                                                            } else {
                                                                Swal.fire({
                                                                    position: "top",
                                                                    text: "false answer",
                                                                    showConfirmButton: false,
                                                                    timer: 1500
                                                                });
                                                                answer = 0;
                                                            }
                                                            $.ajax({
                                                                url: "/answerQS/" + id + "/" + answer,
                                                                type: "GET",
                                                                success: function(response) {
                                                                    setTimeout(() => {
                                                                        window.location.replace(`/getExercise/${ex_id}`);
                                                                    }, 1600);
                                                                },
                                                                error: function(xhr) {
                                                                    alert('Error')
                                                                }
                                                            });
                                                        });
                                                    })
                                                </script>
                                            @endpush
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 p-5">
                                    <img class=" img-fluid rounded" src="/images/exercises/{{ $data->image }}">
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($model == 'TextExercise')
                    {{-- text --}}
                    <div class=" p-2 px-5">
                        <div class=" bg-light rounded p-5">
                            <p class="fs-5">{{ $data->question }}</p>
                            <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                                <img class="img-fluid flex-shrink-0 rounded-circle" src="/images/exercises/{{ $data->image }}"
                                    style="width: 90px; height: 90px;">
                                <div class="px-3 w-100">
                                    <input type="text" class=" form-control" placeholder="enter answer..." name=""
                                        id="ex-text-answer">
                                </div>
                                <i class="fa fa-quote-right fa-3x text-primary me-4 d-none d-sm-flex"></i>
                            </div>
                            @if ($count_ex == $child_count_ex + 1)
                                <div class="d-flex justify-content-center w-100 mt-3">
                                    <a class="btn btn-primary btn-sm rounded-pill Confirm-Answer"
                                        href="{{ route('course.getExercise', ['id' => $ex->id]) }}"
                                        style="display: none">Finish Exercise</a>
                                </div>
                            @else
                                <div class="d-flex justify-content-center w-100 mt-3">
                                    <a class="btn btn-primary btn-sm rounded-pill Confirm-Answer"
                                        href="{{ route('course.getExercise', ['id' => $ex->id]) }}"
                                        style="display: none">Confirm Answer</a>
                                </div>
                            @endif

                            @push('js')
                                <script>
                                    $('input[type=text]').on('change', function() {
                                        $('.' + 'Confirm-Answer').show();
                                    })
                                </script>

                                <script>
                                    $(document).ready(function() {
                                        let corrcet = '{{ $data->correct_answer }}';
                                        let answer = null;
                                        let id = '{{ $exercise->id }}'
                                        let ex_id = '{{ $ex->id }}'
                                        $('.Confirm-Answer').click(function(event) {
                                            event.preventDefault();
                                            if (corrcet == $('#ex-text-answer').val()) {
                                                Swal.fire({
                                                    position: "top",
                                                    text: "true answer",
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                                answer = 1;
                                            } else {
                                                Swal.fire({
                                                    position: "top",
                                                    text: "false answer",
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                                answer = 0;
                                            }
                                            $.ajax({
                                                url: "/answerQS/" + id + "/" + answer,
                                                type: "GET",
                                                success: function(response) {
                                                    setTimeout(() => {
                                                        window.location.replace(`/getExercise/${ex_id}`);
                                                    }, 1600);
                                                },
                                                error: function(xhr) {
                                                    alert('Error')
                                                }
                                            });
                                        });
                                    })
                                </script>
                            @endpush
                        </div>
                    </div>
                @elseif($model == 'SpeckExercise')
                    {{-- speck --}}
                    <div id="game-container">
                        <h1>🎤 English Pronunciation Practice 🎤</h1>
                        <p>Try to pronounce this word:</p>
                        <div id="target-word">{{ $data->text }}</div>
                        <div id="phonetic-hint" class="phonetic-hint" style="display: none">
                            <img src="/images/exercises/{{ $data->image }}" class=" img-fluid" alt="">
                        </div>

                        <div class="progress-container">
                            <div id="progress-bar" class="progress-bar"></div>
                        </div>

                        <button id="mic-button">🎤 Click to Speak</button>

                        <div id="result"></div>
                        <div id="score">Score: <span id="points">0</span> 🌟
                        </div>
                    </div>
                    @push('js')
                        <script>
                            // Game variables
                            let score = 0;
                            let currentWordIndex = 0;
                            let recognition;

                            // DOM elements
                            const targetWordEl = $('#target-word');
                            const phoneticHintEl = $('#phonetic-hint');
                            const micButton = document.getElementById('mic-button');
                            const resultEl = document.getElementById('result');
                            const pointsEl = document.getElementById('points');
                            const progressBar = document.getElementById('progress-bar');
                            let errorAnswer = 0;
                            let id = '{{ $exercise->id }}';
                            let ex_id = '{{ $ex->id }}'

                            // Initialize speech recognition
                            function initSpeechRecognition() {
                                recognition = new(window.SpeechRecognition || window.webkitSpeechRecognition)();
                                recognition.continuous = false;
                                recognition.interimResults = false;
                                recognition.lang = 'en-US';
                                recognition.maxAlternatives = 3; // Get multiple possible interpretations

                                recognition.onstart = () => {
                                    micButton.classList.add('listening');
                                    resultEl.innerHTML = '<div class="emoji">👂 Listening...</div>';
                                    progressBar.style.width = '0%';
                                };

                                recognition.onend = () => {
                                    micButton.classList.remove('listening');
                                };

                                recognition.onresult = (event) => {
                                    const alternatives = Array.from(event.results[0])
                                        .map(alt => ({
                                            transcript: alt.transcript.trim(),
                                            confidence: alt.confidence
                                        }));

                                    processResult(alternatives);
                                };

                                recognition.onerror = (event) => {
                                    resultEl.innerHTML = '<div class="emoji">⚠️ Error: ' + event.error + '</div>';
                                };
                            }

                            // Process recognition results with enhanced analysis
                            function processResult(alternatives) {
                                const targetWord = targetWordEl.text().toLowerCase();
                                let bestMatch = null;

                                // Check each alternative
                                for (const alt of alternatives) {
                                    const spoken = alt.transcript.toLowerCase();

                                    // Exact match
                                    if (spoken === targetWord.toLowerCase()) {
                                        bestMatch = {
                                            match: true,
                                            spoken
                                        };
                                        break;
                                    }

                                    // Phonetic similarity check
                                    if (isPhoneticallySimilar(spoken, targetWord)) {
                                        bestMatch = {
                                            match: true,
                                            spoken
                                        };
                                        break;
                                    }

                                    // Partial match (for multi-word phrases)
                                    if (targetWord.includes(" ") && spoken.includes(targetWord.split(" ")[0])) {
                                        bestMatch = {
                                            match: true,
                                            spoken
                                        };
                                        break;
                                    }
                                }

                                // Handle result
                                if (bestMatch && bestMatch.match) {
                                    handleCorrectPronunciation();
                                } else {
                                    const spokenText = alternatives[0].transcript;
                                    handleIncorrectPronunciation(spokenText);
                                }
                            }

                            // Improved phonetic similarity check
                            function isPhoneticallySimilar(spoken, target) {
                                // Common pronunciation variations
                                const variations = {
                                    "cat": ["kat", "ket"],
                                    "the": ["da", "duh"],
                                    "this": ["dis", "dat"],
                                    "apple": ["appel", "aple"],
                                    "banana": ["bananah", "banana"],
                                    "three": ["tree", "free"]
                                };

                                // Check against known variations
                                if (variations[target] && variations[target].includes(spoken)) {
                                    return true;
                                }

                                // Check for common child pronunciation patterns
                                const commonChildPatterns = [{
                                        from: /θ/g,
                                        to: "f"
                                    }, // "three" -> "free"
                                    {
                                        from: /ð/g,
                                        to: "d"
                                    }, // "this" -> "dis"
                                    {
                                        from: /r/g,
                                        to: "w"
                                    }, // "rabbit" -> "wabbit"
                                    {
                                        from: /l$/g,
                                        to: ""
                                    }, // Dropping final L sounds
                                    {
                                        from: /ŋ/g,
                                        to: "n"
                                    } // "running" -> "runnin"
                                ];

                                let normalizedTarget = target.toLowerCase();
                                let normalizedSpoken = spoken.toLowerCase();

                                // Apply child speech patterns to target for comparison
                                for (const pattern of commonChildPatterns) {
                                    normalizedTarget = normalizedTarget.replace(pattern.from, pattern.to);
                                }

                                return normalizedSpoken === normalizedTarget;
                            }

                            function handleCorrectPronunciation() {
                                score++;
                                pointsEl.textContent = score;
                                resultEl.innerHTML = '<div class="emoji">🎉 Correct! Well done!</div>';
                                animateProgressBar();
                                $.ajax({
                                    url: "/answerQS/" + id + "/1",
                                    type: "GET",
                                    success: function(response) {
                                        Swal.fire({
                                            position: "top",
                                            text: "true answer",
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                        setTimeout(() => {
                                            window.location.replace(`/getExercise/${ex_id}`);
                                        }, 1600);
                                    },
                                    error: function(xhr) {
                                        alert('Error')
                                    }
                                });

                                // Move to next word after delay
                                // setTimeout(nextWord, 1500);
                            }

                            function handleIncorrectPronunciation(spokenText) {
                                resultEl.innerHTML = `
                                            <div class="emoji">❌ Try again!</div>
                                            <small>You said: <b>${spokenText}</b><br>
                                            Correct: <b>${targetWordEl.text()}</b></small>
                                        `;
                                phoneticHintEl.show();
                                errorAnswer++;
                                if (errorAnswer == 3) {
                                    $.ajax({
                                        url: "/answerQS/" + id + "/0",
                                        type: "GET",
                                        success: function(response) {
                                            Swal.fire({
                                                position: "top",
                                                text: "false answer",
                                                showConfirmButton: false,
                                                timer: 1500
                                            });
                                            setTimeout(() => {
                                                window.location.replace(`/getExercise/${ex_id}`);
                                            }, 1600);
                                        },
                                        error: function(xhr) {
                                            alert('Error')
                                        }
                                    });
                                }
                                // Show pronunciation progress
                                progressBar.style.width = '30%';
                                progressBar.style.backgroundColor = '#ff9800';
                            }

                            // function nextWord() {
                            //     currentWordIndex = (currentWordIndex + 1) % englishWords.length;
                            //     targetWordEl.textContent = englishWords[currentWordIndex].word;
                            //     phoneticHintEl.textContent = englishWords[currentWordIndex].phonetic;
                            //     resultEl.innerHTML = `<div>Try to say: <b>${englishWords[currentWordIndex].word}</b></div>`;
                            //     progressBar.style.width = '0%';
                            //     progressBar.style.backgroundColor = '#4CAF50';
                            // }


                            function animateProgressBar() {
                                let width = 0;
                                const interval = setInterval(() => {
                                    if (width >= 100) {
                                        clearInterval(interval);
                                    } else {
                                        width++;
                                        progressBar.style.width = width + '%';
                                    }
                                }, 10);
                            }

                            // Event listener
                            micButton.addEventListener('click', () => {
                                if (!recognition) initSpeechRecognition();

                                if (micButton.classList.contains('listening')) {
                                    recognition.stop();
                                } else {
                                    recognition.start();
                                }
                            });

                            // Initialize first word
                            // nextWord();
                        </script>
                    @endpush
                @elseif($model == 'ListenExercise')
                    {{-- listen --}}
                    <div class="container-xxl py-3 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="container">
                            <div id="game-container">
                                <div class="listen">
                                    <h2>🎧 Listen and Type the Text</h2>
                                    <button onclick="playText()">🔊 Listen</button>
                                    <br>
                                    <input type="text" id="userInput" placeholder="Type the word here">
                                    <br>
                                    <button onclick="checkAnswer()" class="btn btn-primary" id="Confirm-Answer"
                                        disabled>Check</button>
                                    <div class="result" id="resultText"></div>
                                    <div id="hint-img" class="phonetic-hint my-2" style="display: none">
                                        <p>Hint Image:</p>
                                        <img src="/images/exercises/{{ $data->image }}" class=" img-fluid" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @push('js')
                        <script>
                            $('#userInput').on('change', function() {
                                document.getElementById("resultText").textContent = "";
                                $('#Confirm-Answer').removeAttr('disabled');
                            })
                        </script>
                        <script>
                            const words = '{{ $data->text }}';
                            let i = 0;
                            let id = '{{ $exercise->id }}';
                            let ex_id = '{{ $ex->id }}';
                            let currentWord = "";
                            let voices = [];

                            // تحميل الأصوات عند التغيير (Chrome fix)
                            window.speechSynthesis.onvoiceschanged = () => {
                                voices = speechSynthesis.getVoices();
                            };

                            function playText() {
                                currentWord = words;

                                const utterance = new SpeechSynthesisUtterance(currentWord);
                                utterance.lang = "en-US";
                                utterance.rate = 0.5; // سرعة أبطأ قليلًا
                                utterance.pitch = 2.5; // نبرة أعلى تحاكي صوت طفل

                                // محاولة اختيار صوت أنثوي
                                const femaleVoice = voices.find(voice =>
                                    (voice.name.toLowerCase().includes("female") ||
                                        voice.name.toLowerCase().includes("child"))
                                );


                                if (femaleVoice) {
                                    utterance.voice = femaleVoice;
                                }

                                window.speechSynthesis.speak(utterance);

                                // إعادة تعيين النتيجة
                                document.getElementById("resultText").textContent = "";
                                document.getElementById("userInput").value = "";
                            }

                            function checkAnswer() {
                                const input = document.getElementById("userInput").value.trim().toLowerCase();
                                $('#Confirm-Answer').attr("disabled", true);
                                const result = document.getElementById("resultText");
                                if (input == '') alert('no data entered...')
                                else if (input === currentWord) {
                                    result.textContent = "✔️ Correct!";
                                    result.style.color = "green";
                                    $.ajax({
                                        url: "/answerQS/" + id + "/1",
                                        type: "GET",
                                        success: function(response) {
                                            Swal.fire({
                                                position: "top",
                                                text: "true answer",
                                                showConfirmButton: false,
                                                timer: 1500
                                            });
                                            setTimeout(() => {
                                                window.location.replace(`/getExercise/${ex_id}`);
                                            }, 1600);
                                        },
                                        error: function(xhr) {
                                            alert('Error')
                                        }
                                    });
                                } else {
                                    result.textContent = `❌ Try again.`;
                                    $('#hint-img').show()
                                    result.style.color = "red";
                                    i++;
                                    if (i == 3) {
                                        $.ajax({
                                            url: "/answerQS/" + id + "/0",
                                            type: "GET",
                                            success: function(response) {
                                                Swal.fire({
                                                    position: "top",
                                                    text: "false answer",
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                                setTimeout(() => {
                                                    window.location.replace(`/getExercise/${ex_id}`);
                                                }, 1600);
                                            },
                                            error: function(xhr) {
                                                alert('Error')
                                            }
                                        });
                                    }

                                }
                            }
                        </script>
                    @endpush
                @endif
            </div>
        </div>
    @endisset



    {{-- @push('js')
        <script>
            let correct_answer = null;

            function startEx() {
                let id = '{{ $ex->id }}'
                $.ajax({
                    url: "/getExercise/" + id,
                    type: "GET",
                    success: function(response) {
                        console.log(response);
                        if (response.status == 'success') {
                            $('#startExBtn button').hide();
                            $('#startExBtn h5').show();
                            $('#allExCount').empty();
                            $('#stillExCount').empty();
                            $('#allExCount').text(response.count_ex);
                            $('#stillExCount').text((response.child_count_ex + 1));
                            let data = response.exercise.content;

                            if (response.exercise.content_type == 'App\Models\ChoiceExercise') {
                                $('#QsDiv').empty();
                                let choices = null;
                                if (data.choice_types == 'text') {
                                    var myString = data.choices;
                                    var myArray = myString.split("&");

                                    myArray.forEach(function(element) {
                                        choices.append()
                                        console.log(`Element at index ${index}: ${element}`);
                                    });
                                } else {

                                }
                            }

                        } else
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                text: response.msg,
                                showConfirmButton: true,
                                // timer: 1800
                            });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            position: "top",
                            html: "<div class='text-danger'><i class='	fas fa-exclamation-circle fa-lg mx-4'></i>Feild</div>",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                });
            }
        </script>
    @endpush --}}
@endsection
