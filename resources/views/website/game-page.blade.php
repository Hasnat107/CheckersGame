<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkers Game</title>

    <!-- Update CSS paths -->
    <link rel="stylesheet" href="{{ asset('checkers-game/style.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" />

    <!-- Update jQuery and script paths -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</head>


<style>
    .btn-background-img {

        height: 45px;
        width: 155px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-bottom: 27px;
    }

    .timing_background {
        font-size: 20px;
        padding: 15px;
        margin: 20px 0 0 49px !important;
        color: #000;
    }

    .btn-background-img {
        height: 45px;
        margin-left: 50px;
        width: 155px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-bottom: 27px;
        margin-top: 0px;
    }
</style>


<style>
    body,
    html {
        transition: 1s ease-in-out;
        width: 100%;
        height: 100%;
        margin: 0 0;
        padding: 0 0;
    }

    .square {
        float: left;
        width: 80px;
        height: 80px;
    }

    .white_square {
        /*background-color:#F0D2B4;*/
        background-image: url("{{ asset('checkers-game/img/background_for_white_square.png') }}");
        background-size: cover;
        background-repeat: no-repeat;
    }

    .black_square {
        /*background-color :#BA7A3A;*/
        background-image: url("{{asset('checkers-game/img/background_for_black_square.png')}}");
        background-size: cover;
        background-repeat: no-repeat;
    }

    .clear_float {
        clear: both;
    }

    .table {
        position: relative;
        height: 100%;
        margin: 0 auto;
        /* background-image: url("{{ asset('checkers-game/img/new02_bkg_for_chess.png') }}"); */
        background-size: 660px 660px;
        /* background-repeat: no-repeat; */
        margin-left: 70px;
    }

    .highlighted {
        border: 2px solid yellow;
        /* Example highlight effect */

    }

    .score {
        /*	background-color: #1aaaad;*/
        color: white;
        display: none;
        font-size: 45px;
        font-weight: 900;
        height: 150px;
        border-radius: 10%;
        left: 0px;
        letter-spacing: 1px;
        margin: 0 auto;
        padding-top: 30px;
        overflow: hidden;
        position: absolute;
        right: 0px;
        text-align: center;
        top: 15%;
        width: 200px;
        z-index: 8;
        font-family: Calibri, Candara, Segoe, 'Segoe UI', Optima, Arial, sans-serif;
        -webkit-transition: 5s ease-in-out;
        -moz-transition: 5s ease-in-out;
        -o-transition: 5s ease-in-out;
        transition: 5s ease-in-out;
    }

    .image-background {
        background-image: url("./images/chess_img_for_game.png");

    }

    .checker {
        top: 10px;
        left: 20px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        position: absolute;
        /*border: 4px solid white;*/
        cursor: pointer;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px;
        /* background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, rgba(0, 0, 0, 0.2) 100%); Glossy effect */
        /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5), inset 0 2px 4px rgba(255, 255, 255, 0.3); 3D shadow and inner glow */
        transition: transform 0.3s ease-in-out;
    }

    .checker:hover {
        transform: scale(1.1);
    }

    .white_checker::before {
        content: '';
        top: 5px;
        left: 5px;
        width: 50px;
        height: 50px;
        background-color: #626c6e;
        border-radius: 50%;
        z-index: -1;
    }

    .white_checker {
        -webkit-transition: 0.3s ease-in-out;
        -moz-transition: 0.3s ease-in-out;
        -o-transition: 0.3s ease-in-out;
        transition: 0.3s ease-in-out;
        background-image: url("{{ asset('admin/assets/images/checker-1.png') }}");
        ;
        background-size: 100%;
        /* background-color: #626c6e; */
        /* box-shadow: 
    0 4px 8px rgba(0, 0, 0, 0.1),
    inset 0 0 0 8px #5b6365,
    inset 0 0 0 16px #545a5c,
    inset 0 0 0 24px #4d5153,
    inset 0 0 0 32px #46494a,
    inset 0 0 0 40px #3f4142,
    inset 80px 80px 0 40px rgba(76, 80, 82, 1);
*/
    }

    .black_checker::before {
        content: '';
        /* position: absolute; */
        top: 5px;
        left: 5px;
        width: 50px;
        height: 50px;
        background-color: #2c6a61;
        border-radius: 50%;
        z-index: -1;
    }

    .black_checker {
        /*background: #00001F;*/
        /* background-color: #2c6a61; */
        -webkit-transition: 0.3s ease-in-out;
        -moz-transition: 0.3s ease-in-out;
        -o-transition: 0.3s ease-in-out;
        transition: 0.3s ease-in-out;
        /* url("{{ asset('checkers-game/img/new02_bkg_for_chess.png') }}") */
        background-image: url("{{ asset('admin/assets/images/checker-2.png') }}");
        background-size: 100%;
        /* box-shadow: 
    0 4px 8px rgba(0, 0, 0, 0.1),
    inset 0 0 0 8px #29625a,
    inset 0 0 0 16px #265a53,
    inset 0 0 0 24px #23524c,
    inset 0 0 0 32px #204a45,
    inset 0 0 0 40px #1d423e, 
    inset 80px 80px 0 40px #2a5e57;
 */
    }

    .black_background {
        position: fixed;
        width: 100%;
        height: 100%;
        background-color: black;
        opacity: 0.5;
        z-index: 7;
        display: none;
    }

    .lost_checker.checker {
        top: 54px;
        left: 97px;
        width: 54px;
        height: 54px;
        margin-left: 40px;
        border-radius: 50%;
        position: absolute;
        border: 4px solid white;
        cursor: pointer;
    }

    .lost_checker.white_checker {
        /*background: #b9b9b9;*/
        -webkit-transition: 0.3s ease-in-out;
        -moz-transition: 0.3s ease-in-out;
        -o-transition: 0.3s ease-in-out;
        transition: 0.3s ease-in-out;
    }

    .timing_background {
        background-image: url("{{ asset('checkers-game/img/btn-background-img.png') }}");
        background-position: center;
        background-repeat: no-repeat;
        background-size: 100% 100%;
        font-size: 28px;
        padding: 30px 0px;
        color: #000;
        font-weight: 600;
    }

    .lost_checkers_black {
        /*top: 54px !important;*/
        left: 45px !important;
    }

    .lost_checkers_white {
        /*top: 54px !important;*/
        left: 145px !important;
    }

    .lost_checkers_white_count {
        font-size: 20px;
        color: #fff;
        font-weight: 500;
        position: absolute;
        left: 209px;
        top: 118px;
    }

    .lost_checkers_black_count {
        font-size: 20px;
        color: #fff;
        font-weight: 500;
        position: absolute;
        left: 108px;
        top: 118px;
    }


    .turn_white_checker {
        top: 55px;
        left: 20px;
    }

    .turn_black_checker {
        top: 55px;
        left: 20px;
    }


    /*background-image: url(https://checkers4money.site/public/checkers-game/img/btn-background-img.png);*/


    /*. total-spectators-btn{*/

    /*}*/



    @media only screen and (max-width : 640px) {
        .table {
            width: 400px;
            height: 400px;
        }

        .square {
            width: 50px;
            height: 50px;
        }

        .checker {
            width: 32px;
            height: 32px;
        }
    }

    /* New CSS*/

    /*.square{*/
    /*    background-color:transparent !important;*/
    /*}*/
</style>




<body style="background-color: #001f02 !important">



    <!-- Check for error message in the session -->
    <div class="alert alert-danger" id="error-message">You are currently in a game.</div>
    <script>
        // Function to hide a specific element after a delay
        function hideElementAfterDelay(elementId, delay) {
            setTimeout(function() {
                var element = document.getElementById(elementId);
                if (element) {
                    element.style.display = 'none';
                }
            }, delay);
        }
        // Hide success message after 5 seconds (5000 milliseconds)
        hideElementAfterDelay('success-message', 5000);
        // Hide error message after 5 seconds (5000 milliseconds)
        hideElementAfterDelay('error-message', 5000);
    </script>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 mt-5">
                <div class="btn-background-img mt-3">
                    <a class=" exit-btn" href="{{route('leave.Game',$game->id)}}">Exit</a>
                </div>
            </div>






            <!-- Disclaimer Modal -->
            <div class="modal fade" id="disclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
                            <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
                        </div>
                        <div class="modal-body">
                            <p style="color:white;">This website is intended for entertainment purposes only. By using this website, you acknowledge that gambling involves risk and may not be suitable for everyone. Please gamble responsibly and only wager what you can afford to lose. Checkers4Money does not guarantee any winnings, and all outcomes are based on chance.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"><a href="{{ route('home') }}">Close</a></button>
                            <button type="button" class="btn btn-primary" id="continueButton" style="background-color:#fed501;">
                                <p style="color:black;">Continue</p>
                            </button>
                        </div>
                    </div>
                </div>
            </div>



            <style>
                .modal-body ul li {
                    color: #fff;
                    font-size: 20px;
                    text-align: center;
                    list-style: none;
                    /* border-bottom: 1px solid #fbd52b; */
                    margin-bottom: 10px;
                    border-radius: 24px;
                    margin: 12px auto;
                    padding: 7px 0;
                    width: 85%;
                    background: #041820;
                }

                .modal-body ul li:hover {
                    background: #2f9383fa;
                }

                .modal-body ul li a {

                    text-decoration: none;
                    color: #fff;
                }

                .modal-content {
                    border: 3px dotted white !important;
                    border: 3px dotted white !important;
                    border-radius: 41px !important;
                    background: #041820;

                }

                .modal-footer .btn-background-img {
                    /*background-image: url('../images/btn-background-img.png');*/
                    height: 68px;
                    width: 199px;
                    margin: auto;
                    margin-bottom: 1px;
                }

                .modal-title {
                    color: #fbd52b;
                    font-family: Orbitron;
                    font-size: 34px;
                    font-weight: bold;
                }

                .modal-header {
                    background: #259e8b;
                    border-top-left-radius: 40px;
                    border-top-right-radius: 40px;
                    text-align: center;
                    justify-content: center;

                }

                .modal-footer .btn-secondary {
                    color: #000;
                    background-color: #041820 !important;
                    border-color: #041820 !important;
                    font-family: 'Orbitron' !important;
                    font-weight: 900 !important;
                }

                #joinGameModal .code-input {
                    width: 90% !important;
                    margin: 20px !important;
                    padding: 25px;
                }

                .new-game-modal .box-container {
                    flex-wrap: wrap;
                }

                .new-game-modal .box {
                    color: #fff;
                    font-size: 20px;
                    text-align: center;
                    list-style: none;
                    border-radius: 24px;
                    padding: 7px 0;
                    width: 100%;
                    background: #2f938352;
                    cursor: pointer;
                }

                .new-game-modal .box:hover {
                    background: #2f9383fa;
                }

                .new-game-modal .col-6:last-child {
                    margin: auto
                }
            </style>





            <style>
                #exit-confirmation-popup {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background-color: #041820;
                    border: 3px dotted white !important;
                    padding: 20px;
                    text-align: center;
                    z-index: 9999;
                    color: white;
                    border-radius: 50px;

                }

                #confirm-exit-btn {
                    width: 50px;
                    height: 40px;

                }

                #cancel-exit-btn {
                    width: 50px;
                }
            </style>

            <div class="modal-body" id="exit-confirmation-popup" style="display: none;background-color:#041820">
                <div class="modal-header">
                    <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
                    <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
                </div>
                <p style="color:white;">Game will be lost causing other player to win are you sure you want to continue?</p>

                <!--<button id="confirm-exit-btn">Yes</button>-->
                <button id="confirm-exit-btn" class="btn btn-primary" style="background-color:#fed501;">
                    <p style="color:black;">Yes</p>
                </button>
                <button id="cancel-exit-btn" class="btn btn-primary">No</button>
            </div>



            <script>
                // Function to handle player exit
                function handlePlayerExit() {
                    // Show exit confirmation popup
                    showExitPopup();
                }

                // Function to show exit confirmation popup
                function showExitPopup() {
                    $('#exit-confirmation-popup').show();
                }

                // Function to declare the winner
                function declareWinner(winnerColor) {
                    console.log("Player with color " + winnerColor + " wins!");
                    // Add any additional logic here such as displaying a message or updating the UI
                }

                // Attach click event listener to the "Exit" button
                $('.exit-btn').click(function(event) {
                    event.preventDefault(); // Prevent default link behavior

                    // Call function to handle player exit
                    handlePlayerExit();
                });

                // Handle exit confirmation
                $('#confirm-exit-btn').click(function() {
                    // Hide the popup
                    $('#exit-confirmation-popup').hide();

                    // Your logic to determine the winner
                    console.log("Player exited the game.");
                    // Assuming 'the_checker' array contains information about the players
                    if (the_checker[1].color == "white") {
                        // White player exited the game, black player wins
                        declareWinner("black");
                    } else {
                        // Black player exited the game, white player wins
                        declareWinner("white");
                    }
                });

                // Handle cancel exit
                $('#cancel-exit-btn').click(function() {
                    // Hide the popup
                    $('#exit-confirmation-popup').hide();
                });
            </script>



            <style>
                .timing_background {
                    font-size: 20px;
                    padding: 15px;
                }

                .py-3 {
                    padding-bottom: 0rem !important;
                }
            </style>



            <div class="col-md-4 pt-5">

                <div class="text-center pt-2" style="color:white; font-size:55px; font-family:orbitron;">

                    <h1>Room Code: {{$game->room_code}}</h1>
                    @if ($game)
                    @if($game->getMatchUserOne && $game->getMatchUserOne->id == auth()->user()->id )
                    <p> player 1 </p>
                    @elseif($game->getMatchUserTwo && $game->getMatchUserTwo->id == auth()->user()->id)
                    <p> player 2 </p>
                    @else
                    <p> spectating </p>
                    @endif

                    @endif
                </div>
            </div>


        </div>
    </div>



    <div class="container">
        <div class="row">
            <div class="image-background col-md-9">
                <div class="container_1">

                    <div class="next-player counter py-3">
                        <div class="occupied whit-ePiece" id="next-player"></div>
                        <img src="{{ asset('checkers-game/img/user-1.jpg') }}" class="user-img img-fluid" alt="">
                        <span
                            style="font-family: Orbitron;">{{$game && $game->getMatchUserOne ? $game->getMatchUserOne->username : ""}}</span>
                        <!--<p class="timing_background">Time Left to decide: <span class="js-timeout">1:45</span>.</p>-->
                    </div>

                    <!--<div class="game" id="game"></div>-->

                    <!-- astea 2 sunt puse ca indexarea claselor sa inceapa de la 1 -->

                    <div class="checker white_checker" style="visibility: hidden;"> </div>
                    <div class="checker black_checker" style="visibility: hidden;"> </div>


                    <div class="square" style="display: none" id="ht"> </div>
                    <div class="black_background" id="black_background"> </div>

                    <div class="score" id="score">
                        <br>
                    </div>
                    <div class="table" id="table">

                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>
                        <div class="checker white_checker"> </div>

                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>
                        <div class="checker black_checker"> </div>


                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="clear_float"> </div>

                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="square white_square"> </div>
                        <div class="square black_square"> </div>
                        <div class="clear_float"> </div>

                    </div>

                    <div class="counter pb-5">

                        <div>
                            <div class="occupied blackPiece"></div>
                            <span id="white-player-count-pieces"></span>
                            @if($game && $game->getMatchUserTwo)
                            <img src="{{ asset('checkers-game/img/user-1.jpg') }}" class="user-img img-fluid" alt="">
                            @else
                            <a href="#"> <i class="fa-solid fa-plus"></i></a>
                            @endif
                            <span
                                style="font-size: 20px;font-family: Orbitron;">{{$game && $game->getMatchUserTwo ? $game->getMatchUserTwo->username : ""}}</span>
                        </div>

                        <div>
                            <!-- <div class="occupied "></div> -->
                            <span id="black-player-count-pieces"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">


                <div class="play-game-right scrollbar" id="style-4">
                    <div class="force-overflow"></div>

                    <!--<h1 style="color: #fff;padding: 20px 1px; font-size: 27px; text-align: center; font-family: Orbitron;">Total Spectators</h1>-->

                    <!--PLACING THE YELLOW BUTTON-->

                    <div class="exit_btn_background_btn ">
                        <a class="total-spectators-btn" href="javascript:;">Active Game</a>
                    </div>

                    <ul>
                    </ul>




                    <div class="row">
                        <div class="col-md-12  mb-5">

                            <div>
                                <h1 style="color: #fff;padding: 20px 1px; font-size: 27px;
                            text-align: center; font-family: Orbitron;">Turn</h1>
                            </div>

                            <div id="white_turn" class="turn_white_checker lost_checkers_white  checker white_checker text-center ml-5 mt-2"></div>
                            <div id="black_turn" class="turn_black_checker lost_checkers_black  checker black_checker text-center ml-5 mt-2"> </div>

                        </div>

                        <div class="nuc-mar">
                            @if ($game)
                            @if($game->getMatchUserOne && $game->getMatchUserOne->id == auth()->user()->id )
                            <p class="timing_background">Time Left to Decide: <span class="js-timeout">1:45</span>.</p>
                            @elseif($game->getMatchUserTwo && $game->getMatchUserTwo->id == auth()->user()->id)

                            @else

                            @endif

                            @endif
                        </div>

                        <div class="col-md-12 mt-2 mb-5">

                            <h1 style="color: #fff;padding: 20px 1px; font-size: 27px;
                            text-align: center; font-family: Orbitron;">Lost Checkers</h1>
                            <div>
                                <div class="lost_checkers_white lost_checker checker white_checker text-cente mt-2"> </div>
                                <p id="lost_checkers_white_count" class="lost_checkers_white_count">0</p>
                                <div class="lost_checkers_black lost_checker checker black_checker text-center ml-5 mt-2"> </div>
                                <p id="lost_checkers_black_count" class="lost_checkers_black_count">0</p>
                            </div>



                        </div>
                    </div>

                    <!-- Custom modal HTML -->
                    <div id="confirmDrawModal" class="modal" style="width:50%;margin-left:25%;margin-top:25%">

                        <center>
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
                                    <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
                                </div>
                                <!--<div class="modal-title">Confirm Draw</div>-->
                                <p style="color:white;">Other player would like to draw the game, which causes neither player to win nor lose. Both parties have to agree.</p>
                                <div class="modal-footer">
                                    <button class="btn btn-confirm" onclick="handleConfirm(true)">Confirm</button>
                                    <button class="btn btn-cancel" onclick="handleConfirm(false)">Cancel</button>
                                </div>
                            </div>
                    </div>

                    <!-- Link that triggers the custom confirmation modal -->
                    <div class="col-md-3 mt-5" style="margin-left:5%">
                        <div class="btn-background-img">
                            <a class="exits-btn" href="{{route('leave.Game',$game->id)}}" onclick="return handleLinkClick(event)">Draw</a>
                        </div>
                    </div>
                    <style>
                        a.exits-btn {
                            padding: 20px 100px;
                            text-decoration: none;
                            color: #000;
                            text-align: center;
                            line-height: 77px;
                            margin-top: 20px;
                            border-radius: 5px;
                            font-size: 24px;
                            font-weight: bold;
                            cursor: pointer;
                        }
                    </style>
                    <script>
                        // Function to open the modal
                        function confirmDraw() {
                            document.getElementById('confirmDrawModal').style.display = 'block';
                            return new Promise((resolve) => {
                                window.handleConfirm = (choice) => {
                                    document.getElementById('confirmDrawModal').style.display = 'none';
                                    resolve(choice);
                                };
                            });
                        }

                        // Function to handle link click
                        async function handleLinkClick(event) {
                            event.preventDefault(); // Prevent the default action
                            const result = await confirmDraw();
                            if (result) {
                                window.location.href = event.target.href; // Redirect if confirmed
                            }
                        }
                    </script>
                    <!--<div class="exit_btn_background_btn mt-5">-->
                    <!--    <a class="total-spectators-btn" href="javascript:;">Quit</a>-->
                    <!--</div>-->


                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-3 mt-1" style="margin-left:5%">
                                <div class="btn-background-img ">
                                    <a class=" exit-btn" href="{{route('leave.Game',$game->id)}}">Quit</a>
                                </div>
                            </div>
                        </div>
                    </div>




                    <!-- Disclaimer Modal -->
                    <div class="modal fade" id="disclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
                                    <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
                                </div>
                                <div class="modal-body">
                                    <p style="color:white;">This website is intended for entertainment purposes only. By using this website, you acknowledge that gambling involves risk and may not be suitable for everyone. Please gamble responsibly and only wager what you can afford to lose. Checkers4Money does not guarantee any winnings, and all outcomes are based on chance.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"><a href="{{ route('home') }}">Close</a></button>
                                    <button type="button" class="btn btn-primary" id="continueButton" style="background-color:#fed501;">
                                        <p style="color:black;">Continue</p>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <style>
                        #exit-confirmation-popup {
                            position: fixed;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            background-color: black;
                            border: 1px solid black;
                            padding: 20px;
                            text-align: center;
                            z-index: 9999;
                            color: white;
                            border-radius: 50px;

                        }

                        #confirm-exit-btn {
                            width: 50px;
                        }

                        #cancel-exit-btn {
                            width: 50px;
                        }
                    </style>

                    <div id="exit-confirmation-popup" style="display: none;">
                        <p>Game will be lost causing other player to win are you sure you want to continue?</p>
                        <button id="confirm-exit-btn">Yes</button>
                        <button id="cancel-exit-btn">No</button>
                    </div>



                    <script>
                        // Function to handle player exit
                        function handlePlayerExit() {
                            // Show exit confirmation popup
                            showExitPopup();
                        }

                        // Function to show exit confirmation popup
                        function showExitPopup() {
                            $('#exit-confirmation-popup').show();
                        }

                        // Function to declare the winner
                        function declareWinner(winnerColor) {
                            console.log("Player with color " + winnerColor + " wins!");
                            // Add any additional logic here such as displaying a message or updating the UI
                        }

                        // Attach click event listener to the "Exit" button
                        $('.exit-btn').click(function(event) {
                            event.preventDefault(); // Prevent default link behavior

                            // Call function to handle player exit
                            handlePlayerExit();
                        });

                        // Handle exit confirmation
                        $('#confirm-exit-btn').click(function() {
                            // Hide the popup
                            $('#exit-confirmation-popup').hide();

                            // Your logic to determine the winner
                            console.log("Player exited the game.");
                            // Assuming 'the_checker' array contains information about the players
                            if (the_checker[1].color == "white") {
                                // White player exited the game, black player wins
                                declareWinner("black");
                            } else {
                                // Black player exited the game, white player wins
                                declareWinner("white");
                            }
                        });

                        // Handle cancel exit
                        $('#cancel-exit-btn').click(function() {
                            // Hide the popup
                            $('#exit-confirmation-popup').hide();
                        });
                    </script>



                    <style>
                        .timing_background {
                            font-size: 20px;
                            padding: 15px;
                        }

                        .py-3 {
                            padding-bottom: 0rem !important;
                        }
                    </style>




                </div>
            </div>

            <!-- <div>
                        <img src="./images/playgame-heading.png" class="img-fluid" alt="">
                    </div>
                <div class="btn-background-img">
                    <h6><a href="javscript:;">RESIGN</a></h6>

                </div>
                <div class="btn-background-img">
                    <h6><a href="javscript:;">DRAW</a></h6>

                </div>
                <div class="btn-background-img">
                    <h6><a href="javscript:;">QUITE</a></h6>
                </div>

                <div>
                    <img src="./images/white-img.png" class="img-fluid" alt="">
                </div>
                <div>
                    <img src="./images/dot-btn.png" class="img-fluid" alt="">
                </div>
                <div>
                    <img src="./images/your-t.png" class="img-fluid" alt="">
                </div> -->
        </div>

    </div>
    </div>
    </div>

    <div class="d-none">
        <audio controls id="moveSound">
            <source src="{{ asset('checkers-game/drag.mp3') }}" type="audio/mpeg">
        </audio>
    </div>

    <div class="d-none">
        <audio controls id="winSound">
            <source src="{{ asset('checkers-game/winning.mp3') }}" type="audio/mpeg">
        </audio>
    </div>

    <div id="easyModal" class="modal">
        <div class="modal-content">
            <div class="modal-body">
                <p>The <strong id="winner"></strong> player won the game !!</p>
                <p><span id="loser"></span>, whould you take your revenge ???</p>

                <div class="btn-container">
                    <button class="btn" onclick="location.reload()">Yes</button>
                    <button class="btn" onclick="modalClose()">No</button>
                </div>
            </div>
        </div>
    </div>
    <!--<script src="{{ asset('public/checkers-game/function.js') }}"></script>-->
    <script src="{{ asset('checkers-game/script.js') }}"></script>
    <script>
        /*=========COMPLETE REWRITTEN GAME SCRIPT WITH FIXED COLOR SELECTION SUPPORT=========================*/

        // Global Variables
        var square_class = document.getElementsByClassName("square");
        var white_checker_class = document.getElementsByClassName("white_checker");
        var black_checker_class = document.getElementsByClassName("black_checker");
        var table = document.getElementById("table");
        var score = document.getElementById("score");
        var black_background = document.getElementById("black_background");
        var moveSound = document.getElementById("moveSound");
        var winSound = document.getElementById("winSound");
        var windowHeight = window.innerHeight || document.documentElement.clientHeight || document.body.clientHeight;
        var windowWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;
        var moveLength = 80;
        var moveDeviation = 10;
        var Dimension = 1;
        var selectedPiece, selectedPieceindex;
        var upRight, upLeft, downLeft, downRight;
        var contor = 0,
            gameOver = 0;
        var bigScreen = 1;

        var block = [];
        var w_checker = [];
        var b_checker = [];
        var the_checker;
        var oneMove;
        var anotherMove;
        var mustAttack = false;
        var multiplier = 1;

        // Get selected color preference
        const selectedColor = localStorage.getItem('game_color_preference') || 'gray';
        console.log('Selected Color:', selectedColor);

        // Initialize dimensions
        getDimension();
        if (windowWidth > 640) {
            moveLength = 80;
            moveDeviation = 10;
        } else {
            moveLength = 50;
            moveDeviation = 6;
        }

        /*================CLASS DEFINITIONS=========*/

        var square_p = function(square, index) {
            this.id = square;
            this.ocupied = false;
            this.pieceId = undefined;
            this.id.onclick = function() {
                makeMove(index);
            }
        }

        var checker = function(piece, color, square) {
            this.id = piece;
            this.color = color;
            this.king = false;
            this.ocupied_square = square;
            this.alive = true;
            this.attack = false;
            if (square % 8) {
                this.coordX = square % 8;
                this.coordY = Math.floor(square / 8) + 1;
            } else {
                this.coordX = 8;
                this.coordY = square / 8;
            }
            this.id.onclick = function() {
                showMoves(piece);
            }
        }

        checker.prototype.setCoord = function(X, Y) {
            var x = (this.coordX - 1) * moveLength + moveDeviation;
            var y = (this.coordY - 1) * moveLength + moveDeviation;
            this.id.style.top = y + 'px';
            this.id.style.left = x + 'px';
        }

        checker.prototype.changeCoord = function(X, Y) {
            this.coordY += Y;
            this.coordX += X;
        }

        checker.prototype.checkIfKing = function() {
            if (selectedColor === 'gray') {
                // Gray at bottom (rows 6-8), aims for row 1
                // Green at top (rows 1-3), aims for row 8
                if (this.coordY == 1 && !this.king && this.color == "white") {
                    this.king = true;
                    this.id.style.border = "4px solid #FFFF00";
                    this.id.style.backgroundImage = "url('/user-images/blackCrown.png')";
                    this.id.style.backgroundSize = "contain";
                    this.id.style.backgroundRepeat = "no-repeat";
                    this.id.style.backgroundColor = "#5f5f5fff";
                    this.id.style.backgroundBlendMode = "color-dodge";
                }
                if (this.coordY == 8 && !this.king && this.color == "black") {
                    this.king = true;
                    this.id.style.border = "4px solid #FFFF00";
                    this.id.style.backgroundImage = "url('/user-images/greenCrown.png')";
                    this.id.style.backgroundSize = "contain";
                    this.id.style.backgroundRepeat = "no-repeat";
                    this.id.style.backgroundColor = "#1d423e";
                }
            } else {
                // Green at bottom (rows 6-8), aims for row 1
                // Gray at top (rows 1-3), aims for row 8
                if (this.coordY == 1 && !this.king && this.color == "black") {
                    this.king = true;
                    this.id.style.border = "4px solid #FFFF00";
                    this.id.style.backgroundImage = "url('/user-images/greenCrown.png')";
                    this.id.style.backgroundSize = "contain";
                    this.id.style.backgroundRepeat = "no-repeat";
                    this.id.style.backgroundColor = "#1d423e";
                }
                if (this.coordY == 8 && !this.king && this.color == "white") {
                    this.king = true;
                    this.id.style.border = "4px solid #FFFF00";
                    this.id.style.backgroundImage = "url('/user-images/blackCrown.png')";
                    this.id.style.backgroundSize = "contain";
                    this.id.style.backgroundRepeat = "no-repeat";
                    this.id.style.backgroundColor = "#111212";
                }
            }
        }

        /*===============INITIALIZE BOARD SQUARES=================================*/
        for (var i = 1; i <= 64; i++) {
            block[i] = new square_p(square_class[i], i);
        }

        /*================INITIALIZE PIECES BASED ON COLOR SELECTION=================================*/
        if (selectedColor === 'gray') {
            // Gray at bottom (rows 6-8), Green at top (rows 1-3)
            // Initialize Green (Black) pieces at top
            for (var i = 1; i <= 4; i++) {
                b_checker[i] = new checker(black_checker_class[i], "black", 2 * i - 1);
                b_checker[i].setCoord(0, 0);
                block[2 * i - 1].ocupied = true;
                block[2 * i - 1].pieceId = b_checker[i];
            }
            for (var i = 5; i <= 8; i++) {
                b_checker[i] = new checker(black_checker_class[i], "black", 2 * i);
                b_checker[i].setCoord(0, 0);
                block[2 * i].ocupied = true;
                block[2 * i].pieceId = b_checker[i];
            }
            for (var i = 9; i <= 12; i++) {
                b_checker[i] = new checker(black_checker_class[i], "black", 2 * i - 1);
                b_checker[i].setCoord(0, 0);
                block[2 * i - 1].ocupied = true;
                block[2 * i - 1].pieceId = b_checker[i];
            }

            // Initialize Gray (White) pieces at bottom
            for (var i = 1; i <= 4; i++) {
                w_checker[i] = new checker(white_checker_class[i], "white", 56 + 2 * i);
                w_checker[i].setCoord(0, 0);
                block[56 + 2 * i].ocupied = true;
                block[56 + 2 * i].pieceId = w_checker[i];
            }
            for (var i = 5; i <= 8; i++) {
                w_checker[i] = new checker(white_checker_class[i], "white", 40 + 2 * i - 1);
                w_checker[i].setCoord(0, 0);
                block[40 + 2 * i - 1].ocupied = true;
                block[40 + 2 * i - 1].pieceId = w_checker[i];
            }
            for (var i = 9; i <= 12; i++) {
                w_checker[i] = new checker(white_checker_class[i], "white", 24 + 2 * i);
                w_checker[i].setCoord(0, 0);
                block[24 + 2 * i].ocupied = true;
                block[24 + 2 * i].pieceId = w_checker[i];
            }
        } else {
            // Green at bottom (rows 6-8), Gray at top (rows 1-3)
            // Initialize Gray (White) pieces at top
            for (var i = 1; i <= 4; i++) {
                w_checker[i] = new checker(white_checker_class[i], "white", 2 * i - 1);
                w_checker[i].setCoord(0, 0);
                block[2 * i - 1].ocupied = true;
                block[2 * i - 1].pieceId = w_checker[i];
            }
            for (var i = 5; i <= 8; i++) {
                w_checker[i] = new checker(white_checker_class[i], "white", 2 * i);
                w_checker[i].setCoord(0, 0);
                block[2 * i].ocupied = true;
                block[2 * i].pieceId = w_checker[i];
            }
            for (var i = 9; i <= 12; i++) {
                w_checker[i] = new checker(white_checker_class[i], "white", 2 * i - 1);
                w_checker[i].setCoord(0, 0);
                block[2 * i - 1].ocupied = true;
                block[2 * i - 1].pieceId = w_checker[i];
            }

            // Initialize Green (Black) pieces at bottom
            for (var i = 1; i <= 4; i++) {
                b_checker[i] = new checker(black_checker_class[i], "black", 56 + 2 * i);
                b_checker[i].setCoord(0, 0);
                block[56 + 2 * i].ocupied = true;
                block[56 + 2 * i].pieceId = b_checker[i];
            }
            for (var i = 5; i <= 8; i++) {
                b_checker[i] = new checker(black_checker_class[i], "black", 40 + 2 * i - 1);
                b_checker[i].setCoord(0, 0);
                block[40 + 2 * i - 1].ocupied = true;
                block[40 + 2 * i - 1].pieceId = b_checker[i];
            }
            for (var i = 9; i <= 12; i++) {
                b_checker[i] = new checker(black_checker_class[i], "black", 24 + 2 * i);
                b_checker[i].setCoord(0, 0);
                block[24 + 2 * i].ocupied = true;
                block[24 + 2 * i].pieceId = b_checker[i];
            }
        }

        // White always starts first
        the_checker = w_checker;

        /*================HELPER FUNCTIONS FOR MOVEMENT=================================*/
        function getMovementDirections(piece) {
            var directions = {};

            if (selectedColor === 'gray') {
                // Gray at bottom, Green at top
                if (piece.color == "white") {
                    // White (Gray) moves UP (toward row 1)
                    directions.forwardLeft = -9; // up-left
                    directions.forwardRight = -7; // up-right
                    directions.backwardLeft = 7; // down-left
                    directions.backwardRight = 9; // down-right
                    directions.targetRow = 1;
                    directions.startRow = 8;
                } else {
                    // Black (Green) moves DOWN (toward row 8)
                    directions.forwardLeft = 7; // down-left
                    directions.forwardRight = 9; // down-right
                    directions.backwardLeft = -9; // up-left
                    directions.backwardRight = -7; // up-right
                    directions.targetRow = 8;
                    directions.startRow = 1;
                }
            } else {
                // Green at bottom, Gray at top
                if (piece.color == "white") {
                    // White (Gray) moves DOWN (toward row 8)
                    directions.forwardLeft = 7; // down-left
                    directions.forwardRight = 9; // down-right
                    directions.backwardLeft = -9; // up-left
                    directions.backwardRight = -7; // up-right
                    directions.targetRow = 8;
                    directions.startRow = 1;
                } else {
                    // Black (Green) moves UP (toward row 1)
                    directions.forwardLeft = -9; // up-left
                    directions.forwardRight = -7; // up-right
                    directions.backwardLeft = 7; // down-left
                    directions.backwardRight = 9; // down-right
                    directions.targetRow = 1;
                    directions.startRow = 8;
                }
            }

            return directions;
        }

        /*================PIECE SELECTION AND MOVEMENT DISPLAY==============*/
        function showMoves(piece) {
            var match = false;
            mustAttack = false;

            if (selectedPiece) {
                erase_roads(selectedPiece);
            }

            selectedPiece = piece;
            var i, j;

            for (j = 1; j <= 12; j++) {
                if (the_checker[j].id == piece) {
                    i = j;
                    selectedPieceindex = j;
                    match = true;
                }
            }

            if (oneMove && !attackMoves(oneMove)) {
                changeTurns(oneMove);
                oneMove = undefined;
                return false;
            }

            if (oneMove && oneMove != the_checker[i]) {
                return false;
            }

            if (!match) {
                return 0;
            }

            var currentPiece = the_checker[i];
            var dirs = getMovementDirections(currentPiece);

            // Reset all possible moves
            upRight = undefined;
            upLeft = undefined;
            downLeft = undefined;
            downRight = undefined;

            // Check for attacks first
            attackMoves(currentPiece);

            // If no attacks, show regular moves
            if (!mustAttack) {
                // Forward moves (always available for all pieces)
                upLeft = checkSimpleMove(currentPiece, dirs.forwardLeft);
                upRight = checkSimpleMove(currentPiece, dirs.forwardRight);

                // Backward moves (only for kings)
                if (currentPiece.king) {
                    downLeft = checkSimpleMove(currentPiece, dirs.backwardLeft);
                    downRight = checkSimpleMove(currentPiece, dirs.backwardRight);
                }
            }

            if (downLeft || downRight || upLeft || upRight) {
                return true;
            }
            return false;
        }

        function checkSimpleMove(piece, offset) {
            var targetSquare = piece.ocupied_square + offset;

            // Check if target square is valid and not occupied
            if (targetSquare >= 1 && targetSquare <= 64 && !block[targetSquare].ocupied) {
                // Check if move doesn't wrap around board edges
                var currentX = piece.coordX;
                var targetX = targetSquare % 8 || 8;

                // Ensure the move is only one square diagonally (X coordinate changes by 1)
                if (Math.abs(targetX - currentX) == 1) {
                    block[targetSquare].id.style.background = "#704923";
                    return targetSquare;
                }
            }
            return undefined;
        }

        function erase_roads(piece) {
            if (downRight) block[downRight].id.style.background = "#BA7A3A";
            if (downLeft) block[downLeft].id.style.background = "#BA7A3A";
            if (upRight) block[upRight].id.style.background = "#BA7A3A";
            if (upLeft) block[upLeft].id.style.background = "#BA7A3A";
        }

        function executeMove(offset) {
            var piece = the_checker[selectedPieceindex];
            var oldSquare = piece.ocupied_square;
            var newSquare = oldSquare + offset;

            // Calculate coordinate changes
            var oldX = piece.coordX;
            var oldY = piece.coordY;
            var newX = newSquare % 8 || 8;
            var newY = Math.floor((newSquare - 1) / 8) + 1;

            var deltaX = newX - oldX;
            var deltaY = newY - oldY;

            // Update piece coordinates
            piece.changeCoord(deltaX, deltaY);
            piece.setCoord(0, 0);

            // Update board state
            block[oldSquare].ocupied = false;
            block[oldSquare].pieceId = undefined;
            block[newSquare].ocupied = true;
            block[newSquare].pieceId = piece;
            piece.ocupied_square = newSquare;
        }

        function attackMoves(ckc) {
            upRight = undefined;
            upLeft = undefined;
            downRight = undefined;
            downLeft = undefined;

            var dirs = getMovementDirections(ckc);

            // Check forward attacks (always available)
            upLeft = checkAttackMove(ckc, dirs.forwardLeft);
            upRight = checkAttackMove(ckc, dirs.forwardRight);

            // Check backward attacks (only for kings)
            if (ckc.king) {
                downLeft = checkAttackMove(ckc, dirs.backwardLeft);
                downRight = checkAttackMove(ckc, dirs.backwardRight);
            }

            return (upLeft != undefined || upRight != undefined || downRight != undefined || downLeft != undefined);
        }

        function checkAttackMove(piece, offset) {
            var jumpSquare = piece.ocupied_square + offset;
            var landSquare = piece.ocupied_square + (offset * 2);

            // Check if both squares are valid
            if (jumpSquare < 1 || jumpSquare > 64 || landSquare < 1 || landSquare > 64) {
                return undefined;
            }

            // Check if jump square has enemy piece and land square is empty
            if (block[jumpSquare].ocupied &&
                block[jumpSquare].pieceId.color != piece.color &&
                !block[landSquare].ocupied) {

                // Check if move doesn't wrap around board edges
                var currentX = piece.coordX;
                var jumpX = jumpSquare % 8 || 8;
                var landX = landSquare % 8 || 8;

                // Ensure proper diagonal movement (X changes by 2 total)
                if (Math.abs(landX - currentX) == 2 && Math.abs(jumpX - currentX) == 1) {
                    mustAttack = true;
                    block[landSquare].id.style.background = "#704923";
                    return landSquare;
                }
            }

            return undefined;
        }

        let aliveCount = {
            white: 12,
            black: 12
        };

        function eliminateCheck(indexx) {
            if (indexx < 1 || indexx > 64) return 0;
            var x = block[indexx].pieceId;
            if (x && x.alive) {
                x.alive = false;
                block[indexx].ocupied = false;
                x.id.style.display = "none";
                aliveCount[x.color === "white" ? "white" : "black"]--;
            }
        }

        function makeMove(index) {
            var isMove = false;
            if (!selectedPiece) return false;

            if (index != upLeft && index != upRight && index != downLeft && index != downRight) {
                erase_roads(0);
                selectedPiece = undefined;
                return false;
            }

            var piece = the_checker[selectedPieceindex];
            var dirs = getMovementDirections(piece);
            var offset = 0;
            var jumpedSquare = undefined;

            // Determine which move was made and calculate offset
            if (index == upLeft) {
                offset = dirs.forwardLeft * (mustAttack ? 2 : 1);
                if (mustAttack) jumpedSquare = piece.ocupied_square + dirs.forwardLeft;
                isMove = true;
            } else if (index == upRight) {
                offset = dirs.forwardRight * (mustAttack ? 2 : 1);
                if (mustAttack) jumpedSquare = piece.ocupied_square + dirs.forwardRight;
                isMove = true;
            } else if (piece.king && index == downLeft) {
                offset = dirs.backwardLeft * (mustAttack ? 2 : 1);
                if (mustAttack) jumpedSquare = piece.ocupied_square + dirs.backwardLeft;
                isMove = true;
            } else if (piece.king && index == downRight) {
                offset = dirs.backwardRight * (mustAttack ? 2 : 1);
                if (mustAttack) jumpedSquare = piece.ocupied_square + dirs.backwardRight;
                isMove = true;
            }

            if (isMove) {
                executeMove(offset);

                // Eliminate jumped piece if this was an attack
                if (mustAttack && jumpedSquare) {
                    eliminateCheck(jumpedSquare);
                }

                erase_roads(0);
                piece.checkIfKing();
                playSound(moveSound);

                // Check for additional attacks
                anotherMove = undefined;
                if (mustAttack) {
                    anotherMove = attackMoves(piece);
                }

                if (anotherMove) {
                    oneMove = piece;
                    showMoves(oneMove.id);
                } else {
                    oneMove = undefined;
                    changeTurns(piece);
                    restartTimer();
                    gameOver = checkIfLost();
                    if (gameOver) {
                        setTimeout(function() {
                            declareWinner();
                        }, 3000);
                        return false;
                    }
                    gameOver = checkForMoves();
                    if (gameOver) {
                        setTimeout(function() {
                            declareWinner();
                        }, 3000);
                        return false;
                    }
                }
            }
        }

        function changeTurns(ckc) {
            if (ckc.color == "white") {
                the_checker = b_checker;
            } else {
                the_checker = w_checker;
            }
        }

        function checkIfLost() {
            return aliveCount[the_checker[1].color === "white" ? "white" : "black"] === 0;
        }

        function checkForMoves() {
            for (var i = 1; i <= 12; i++) {
                if (the_checker[i].alive) {
                    var hasMove = showMoves(the_checker[i].id);
                    if (hasMove) {
                        erase_roads(0);
                        return false;
                    }
                }
            }
            return true;
        }

        function declareWinner(forcedWinner = null) {
            playSound(winSound);
            black_background.style.display = "none";
            score.style.display = "block";
            score.style.width = "400px";
            score.style.height = "400px";
            var winner, text;

            // Check if there's a forced winner (from exit/quit)
            if (forcedWinner) {
                if (forcedWinner === "green") {
                    winner = '<img src="/user-images/Trophy_black.png" height="380px">';
                    text = "Green";
                } else {
                    winner = '<img src="/user-images/Trophy_green.png" height="380px">';
                    text = "Gray";
                }
            } else {
                // Normal game end logic
                if (the_checker[1].color == "white") {
                    winner = '<img src="/user-images/Trophy_black.png" height="380px">';
                    text = "Green";
                } else {
                    winner = '<img src="/user-images/Trophy_green.png" height="380px">';
                    text = "Gray";
                }
            }

            score.innerHTML = winner + " wins";

            // Create exit button
            var exitButton = document.createElement('button');
            exitButton.textContent = 'Exit Game';
            exitButton.style.cssText = 'margin-top: 20px; padding: 10px 30px; font-size: 18px; cursor: pointer; background-color: #4CAF50; color: white; border: none; border-radius: 5px;';
            exitButton.onclick = function() {
                gameOver = 2; // Mark game as officially over
                window.location.href = "/play-game";
            };
            score.appendChild(exitButton);
        }

        // Remove the createExitModal function and use the existing HTML modal instead

        // Add browser back button warning with existing modal
        window.history.pushState(null, '', window.location.href);
        window.addEventListener('popstate', function(event) {
            if (gameOver === 0) {
                window.history.pushState(null, '', window.location.href);
                $('#exit-confirmation-popup').show();
            }
        });

        // Update the existing exit button handlers to work with our game logic
        $(document).ready(function() {
            // Handle the "Quit" button click
            $('.exit-btn').click(function(event) {
                event.preventDefault();
                $('#exit-confirmation-popup').show();
            });

            // Handle exit confirmation
            $('#confirm-exit-btn').click(function() {
                $('#exit-confirmation-popup').hide();

                // Determine winner based on who is leaving
                var winnerColor;
                if (selectedColor === 'gray') {
                    // Gray player is leaving, Green wins
                    winnerColor = "green";
                } else {
                    // Green player is leaving, Gray wins
                    winnerColor = "gray";
                }

                gameOver = 2;

                // Show winner and then redirect
                declareWinner(winnerColor);

                setTimeout(function() {
                    window.location.href = $('.exit-btn').attr('href');
                }, 3000);
            });

            // Handle cancel exit
            $('#cancel-exit-btn').click(function() {
                $('#exit-confirmation-popup').hide();
                if (gameOver === 0) {
                    window.history.pushState(null, '', window.location.href);
                }
            });
        });

        // Add beforeunload event for closing tab/window
        window.addEventListener('beforeunload', function(e) {
            if (gameOver === 0) {
                e.preventDefault();
                e.returnValue = '';
                return '';
            }
        });

        function playSound(sound) {
            if (sound) sound.play();
        }

        function getDimension() {
            contor++;
            windowHeight = window.innerHeight || document.documentElement.clientHeight || document.body.clientHeight;
            windowWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;
        }

        document.getElementsByTagName("BODY")[0].onresize = function() {
            getDimension();
            var cpy_bigScreen = bigScreen;

            if (windowWidth < 650) {
                moveLength = 50;
                moveDeviation = 6;
                if (bigScreen == 1) bigScreen = -1;
            }
            if (windowWidth > 650) {
                moveLength = 80;
                moveDeviation = 10;
                if (bigScreen == -1) bigScreen = 1;
            }

            if (bigScreen != cpy_bigScreen) {
                for (var i = 1; i <= 12; i++) {
                    b_checker[i].setCoord(0, 0);
                    w_checker[i].setCoord(0, 0);
                }
            }
        }

        // Timer functionality
        var interval;

        function countdown() {
            interval = setInterval(function() {
                var timer = $('.js-timeout').html();
                timer = timer.split(':');
                var minutes = parseInt(timer[0], 10);
                var seconds = parseInt(timer[1], 10);
                seconds -= 1;

                if (minutes < 0) return;
                else if (seconds < 0 && minutes != 0) {
                    minutes -= 1;
                    seconds = 45;
                } else if (seconds < 10 && String(seconds).length != 2) {
                    seconds = '0' + seconds;
                }

                $('.js-timeout').html(minutes + ':' + seconds);

                if (minutes == 0 && seconds == 0) {
                    clearInterval(interval);
                    changeTurns(the_checker[1]);
                    gameOver = checkIfLost();
                    if (gameOver) {
                        clearInterval(interval);
                        setTimeout(function() {
                            declareWinner();
                        }, 0);
                        return;
                    }
                    gameOver = checkForMoves();
                    if (gameOver) {
                        clearInterval(interval);
                        setTimeout(function() {
                            declareWinner();
                        }, 0);
                        return;
                    }
                    setTimeout(function() {
                        $('.js-timeout').text("1:45");
                        countdown();
                    }, 100);
                }
            }, 1000);
        }

        function restartTimer() {
            clearInterval(interval);
            $('.js-timeout').text("1:45");
            countdown();
        }

        $('.js-timeout').text("1:45");
        countdown();

        // Sound effects
        const divs = document.querySelectorAll('.checker');
        const abc = () => {
            var audio = new Audio("/checkers-game/Mouse-Click-sound.mp3");
            audio.oncanplaythrough = function() {
                audio.play();
                audio.loop = false;
            }
        }
        divs.forEach(el => el.addEventListener('click', event => {
            return abc();
        }));

        // UI updates
        setInterval(function() {
            if (the_checker[1].color == "white") {
                document.getElementById("white_turn").classList.add("highlighted");
                document.getElementById("black_turn").classList.remove("highlighted");
            } else {
                document.getElementById("black_turn").classList.add("highlighted");
                document.getElementById("white_turn").classList.remove("highlighted");
            }

            const blackCheckers = document.querySelectorAll('.black_checker');
            const whiteCheckers = document.querySelectorAll('.white_checker');
            let blackSpanCount = document.getElementById("lost_checkers_black_count");
            let whiteSpanCount = document.getElementById("lost_checkers_white_count");
            let hiddenBlackCheckersCount = 0;
            let hiddenWhiteCheckersCount = 0;

            blackCheckers.forEach(checker => {
                if (window.getComputedStyle(checker).getPropertyValue('display') === 'none') {
                    hiddenBlackCheckersCount++;
                }
            });

            whiteCheckers.forEach(checker => {
                if (window.getComputedStyle(checker).getPropertyValue('display') === 'none') {
                    hiddenWhiteCheckersCount++;
                }
            });

            if (blackSpanCount) blackSpanCount.innerHTML = hiddenBlackCheckersCount;
            if (whiteSpanCount) whiteSpanCount.innerHTML = hiddenWhiteCheckersCount;
        }, 1000);

        const checkers = document.querySelectorAll('.black_checker, .white_checker');

        function toggleHighlight() {
            document.querySelectorAll('.highlighted').forEach(element => {
                element.classList.remove('highlighted');
            });
            this.classList.toggle('highlighted');
        }

        checkers.forEach(checker => {
            checker.addEventListener('click', toggleHighlight);
        });
    </script>



</body>

</html>