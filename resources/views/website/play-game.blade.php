@extends('website.layouts.main')

@section('content')
@push('css')
<style>
    .modal-body ul li {
        color: #fff;
        font-size: 20px;
        text-align: center;
        list-style: none;
        margin-bottom: 10px;
        border-radius: 24px;
        margin: 12px auto;
        padding: 7px 0;
        width: 85%;
        background: #2f938352;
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
        border-radius: 41px !important;
        background: #041820;
    }

    .modal-footer .btn-background-img {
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
        margin: auto;
    }

    .color-selection-container {
        padding: 20px;
    }

    .color-option {
        cursor: pointer;
        text-align: center;
        padding: 20px;
        border-radius: 24px;
        background: #2f938352;
        transition: all 0.3s ease;
        height: 100%;
    }

    .color-option:hover {
        background: #2f9383fa;
        transform: scale(1.05);
    }

    .color-option.selected {
        background: #2f9383fa;
        border: 3px solid #fbd52b;
        box-shadow: 0 0 20px rgba(251, 213, 43, 0.5);
    }

    .color-preview {
        width: 120px;
        height: 120px;
        margin: 0 auto 15px;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .gray-preview {
        background: linear-gradient(135deg, #6e7c8a 0%, #4a5662 100%);
    }

    .green-preview {
        background: linear-gradient(135deg, #2f9383 0%, #1a5f54 100%);
    }

    .color-option h4 {
        color: #fff;
        font-family: 'Orbitron', sans-serif;
        font-size: 24px;
        font-weight: bold;
        margin: 0;
    }
</style>
@endpush

<div class="modal" id="disclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" data-backdrop="static" data-keyboard="false" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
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

<section class="play-game-main-section">
    <div class="container">
        <div class="row frame">
            <div class="col-md-10 mx-auto mt-5">
                <div class="text-center py-5">
                    <img src="{{asset('public/website/images//checkers-heading.png')}}" class="img-fluid" alt="">
                </div>
                <p>Welcome to Checkers4Money, it is a gambling site where you pay a monthly subscription of $14.99 for access. We are your premier online gambling platform designed to provide you with an unparalleled gaming experience. We are committed to delivering top-tier entertainment while ensuring the utmost safety and fairness for our valued customers. In this article, we will delve into the world of Checkers4Money, outlining our core values, the wide array of games we offer, and our dedication to responsible gambling.!</p>
            </div>
            <div class="col-md-12">
                <div class="play-now-left">
                    <div class="play-now-div">
                        <h1>PLAY NOW</h1>
                        <div class="btn-background-img">
                            <h6><a href="javascript:void(0);" data-toggle="modal" data-target="#newGameModal">NEW GAME</a></h6>
                        </div>
                        <div class="btn-background-img">
                            <h6><a href="javascript:void(0);" data-toggle="modal" data-target="#joinGameModal">JOIN GAME</a></h6>
                        </div>
                        <div class="btn-background-img">
                            <h6><a href="{{ route('payment.authorization') }}">PAYMENT PAGE</a></h6>
                        </div>
                        <div class="btn-background-img">
                            <h6><a href="{{ route('user.withdrawalRequest') }}">Withdraw Winnings</a></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="play-game-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="text-center py-4 ">
                    <img src="{{asset('public/website/images//che-rules.png')}}" class="img-fluid" alt="">
                </div>
                <p>Welcome to Checkers4Money, where we take the game of checkers to a whole new level! To ensure that every player enjoys a fair and exciting experience, it's crucial to understand the rules of checkers inside and out. Whether you're a seasoned pro or a newcomer to the game, this comprehensive guide will walk you through the intricacies of checkers rules, providing you with the knowledge you need to compete, strategize, and win. Get ready to embark on your checkers journey with confidence, knowing that you've got the rules on your side.</p>
                <h3 style="color:#259e8b;">The Basics of Checkers</h3>
                <p>Checkers, also known as draughts, is a classic two-player board game played on an 8x8 grid. Each player controls 12 pieces, typically represented by discs of contrasting colors—traditionally, red and black or white and black. The primary objective of the game is to capture all of your opponent's pieces or immobilize them, leaving them with no legal moves.</p>
                <h4 style="color:#259e8b;">Setup</h4>
                <ol>
                    <li style="color:white;">The board consists of 64 squares arranged in an 8x8 grid.</li>
                    <li style="color:white;">Players set up their 12 pieces on the three rows closest to them (the first three rows for each player).</li>
                    <li style="color:white;">The pieces should be placed on the dark squares, leaving the two rows closest to each player empty.</li>
                </ol>
                <h4 style="color:#259e8b;">Movement</h4>
                <ol>
                    <li style="color:white;">Pieces move diagonally forward one square at a time.</li>
                    <li style="color:white;">Capturing an opponent's piece is mandatory if it's adjacent diagonally and there's an empty square immediately beyond it</li>
                    <li style="color:white;">Kings: When a piece reaches the opponent's back row, it becomes a "king." Kings can move diagonally in any direction and capture pieces forwards and backwards.</li>
                </ol>
                <h4 style="color:#259e8b;">Capturing</h4>
                <ol>
                    <li style="color:white;">You must jump over your opponent's piece if it's diagonally adjacent and there's an empty square behind it.</li>
                    <li style="color:white;">Multiple captures: If a piece captures an opponent's piece and lands in a position to capture another, it must continue capturing until no more captures are possible.</li>
                </ol>
                <h4 style="color:#259e8b;">Winning</h4>
                <ol>
                    <li style="color:white;">The game is won when one player captures all of their opponent's pieces or blocks them so they cannot make any legal moves.</li>
                </ol>
                <h4 style="color:#259e8b;">Checkers4Money Gameplay</h4>
                <p>At Checkers4Money, we've incorporated these classic rules into our online platform, making it easy for you to enjoy checkers with real money stakes. Here's how it works:</p>
                <ol>
                    <li style="color:white;">Sign up and deposit funds: Register an account on Checkers4Money and deposit the amount you want to wager into your account balance.</li>
                    <li style="color:white;">Find a match: Browse available matches or challenge other players to a game.</li>
                    <li style="color:white;">Make your move: Use our intuitive interface to move your pieces following the rules of checkers.</li>
                    <li style="color:white;">Capture and win: Strategically capture your opponent's pieces, aiming for victory and cash rewards.</li>
                </ol>
                <h4 style="color:#259e8b;">Fair Play and Responsible Gambling</h4>
                <p>Checkers4Money takes fairness and responsible gambling seriously. Our platform ensures that all players abide by the rules, and we have mechanisms in place to prevent cheating or unfair practices. We also encourage responsible gambling and offer features to help players set limits and take breaks when needed.</p>
                <div class="text-center py-4">
                    <img src="{{asset('public/website/images//game-play-heading.png')}}" class="img-fluid" alt="">
                </div>
                <h4 style="color:#259e8b;">Introduction:</h4>
                <p>In the dynamic world of online gambling, the success of a platform is often measured by the quality of its gameplay. At Checkers4Money, we take pride in offering an unparalleled gaming experience that combines professionalism, excitement, and engagement. Our commitment to excellence in gameplay sets us apart in the industry, making us the preferred choice for discerning gamblers. Join us as we delve into the core aspects of our gameplay that make Checkers4Money a true standout in the online gambling business.</p>
                <ol>
                    <li style="color:white;">
                        <h4>Diverse Range of Games:</h4>
                        <p>Checkers4Money boasts a vast and diverse selection of games to cater to every gambling enthusiast's preferences. Whether you're a fan of classic casino games like blackjack, roulette, and poker or you prefer cutting-edge video slots and live dealer games, we have it all. Our expansive game library ensures that players always have something new and exciting to explore, keeping the gameplay experience fresh and engaging.</p>
                    </li>
                    <li style="color:white;">
                        <h4>User-Friendly Interface:</h4>
                        <p>Navigating through Checkers4Money's platform is a breeze, thanks to our intuitive and user-friendly interface. We have invested in creating a seamless and responsive website that allows players to easily access their favorite games, manage their accounts, and enjoy a hassle-free gambling experience. Our user-centric design ensures that players can focus on the gameplay without any distractions.</p>
                    </li>
                    <li style="color:white;">
                        <h4>Cutting-Edge Technology:</h4>
                        <p>To deliver a top-notch gameplay experience, Checkers4Money leverages the latest in gaming technology. Our games are powered by industry-leading software providers, ensuring stunning graphics, smooth animations, and fair gameplay. Whether you're playing on a desktop or a mobile device, you can expect a visually immersive and technologically advanced gaming experience.</p>
                    </li>
                    <li style="color:white;">
                        <h4>Live Dealer Games:</h4>
                        <p>For those seeking the thrill of a land-based casino from the comfort of their own home, Checkers4Money offers an impressive array of live dealer games. Interact with professional dealers in real-time while playing classics like blackjack, roulette, and baccarat. Our live dealer games add an authentic touch to the gameplay, creating a captivating and immersive atmosphere.</p>
                    </li>
                    <li style="color:white;">
                        <h4>Secure and Fair Gameplay:</h4>
                        <p>We understand the importance of trust in the online gambling industry. That's why Checkers4Money is committed to providing a secure and fair gaming environment. Our platform is equipped with state-of-the-art security measures to protect player data, and our games are regularly audited for fairness by independent agencies. Players can rest assured that they are getting a fair shot at winning.</p>
                    </li>
                    <li style="color:white;">
                        <h4>Promotions and Loyalty Programs:</h4>
                        <p>To enhance the gameplay experience, Checkers4Money offers a range of promotions and loyalty programs. From welcome bonuses for new players to ongoing rewards for our loyal patrons, we ensure that our players receive added value for their gameplay. These incentives make the gaming experience even more exciting and rewarding.</p>
                    </li>
                </ol>
                <div class="text-center py-4">
                    <img src="{{asset('public/website/images//winning.png')}}" class="img-fluid" alt="">
                </div>
                <p>Welcome to Checkers4Money, where winning isn't just a stroke of luck, but a calculated journey. Our platform offers a world of possibilities, from classic casino games to cutting-edge slots and sports betting, catering to your unique gaming preferences. Trust is our foundation, as we operate under strict regulations and prioritize security, ensuring your personal information and transactions are safeguarded. We empower you with winning strategies, from beginner tutorials to expert advice, and reward your dedication with enticing bonuses and promotions. Our 24/7 customer support team is here to assist, making your path to victory smoother. Checkers4Money is your partner in the pursuit of success in online gambling, where every moment is an opportunity to win big. Join us and start your winning journey today.</p>
            </div>
            <div class="col-md-6 mx-auto back-btn text-center">
                <a href="javascript:;">BACK TO GAME</a>
            </div>
        </div>
    </div>
</section>

<!-- New Game Modal -->
<div class="modal fade" id="newGameModal" tabindex="-1" role="dialog" aria-labelledby="newGameModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newGameModalLabel">Match Rooms</h5>
            </div>
            <form action="{{route('new.Game')}}" id="box-form" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="betting_amount" id="betting_amount" value="">
                    <div class="new-game-modal">
                        <div class="row">
                            @for ($i = 0; $i < 5; $i++)
                                <div class="col-6" style="flex-basis: 50%; padding: 5px;">
                                <div class="box" data-price="{{ ($i + 1) * 5 }}">
                                    ${{ ($i + 1) * 5 }}
                                </div>
                        </div>
                        @endfor
                    </div>
                </div>
                <div id="error-message" class="alert alert-danger" style="width: 90%; margin: 20px; display: none"></div>
                @error('betting_amount')
                <div class="alert alert-danger" id="second-error" style="width: 90%; margin: 20px;">
                    {{$message}}
                </div>
                @enderror
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-secondary btn-background-img">Next</button>
        </div>
        </form>
    </div>
</div>
</div>

<!-- Spectators Modal -->
<div class="modal fade" id="gameModal" tabindex="-1" role="dialog" aria-labelledby="gameModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="gameModalLabel">Match Rooms</h5>
            </div>
            <div class="modal-body">
                <ul>
                    @foreach($rooms as $key=> $room)
                    <li><a href="{{route('add.Spectators',$room->id)}}">Match Room {{$key+1}}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Join Game Modal -->
<div class="modal fade" id="joinGameModal" tabindex="-1" role="dialog" aria-labelledby="joingameModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="joingameModalLabel">Join A Game</h5>
            </div>
            <form action="{{route('enter.Game')}}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" class="form-control code-input" name="room_code" placeholder="Paste Code here..." />
                    @error('room_code')
                    <div class="alert alert-danger" style="width: 90%; margin: 20px;">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="modal-footer" style="margin: 10px;">
                    <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-secondary btn-background-img">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Color Selection Modal -->
<div class="modal fade" id="colorSelectionModal" tabindex="-1" role="dialog" aria-labelledby="colorSelectionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="colorSelectionModalLabel">Select Your Game Color</h5>
            </div>
            <form action="{{route('new.Game')}}" method="POST" id="color-selection-form">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="selected_color" id="selected_color" value="">
                    <input type="hidden" name="betting_amount" id="color_betting_amount" value="">
                    <div class="color-selection-container">
                        <div class="row">
                            <div class="col-6">
                                <div class="color-option" data-color="gray">
                                    <div class="color-preview gray-preview"></div>
                                    <h4>Gray</h4>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="color-option" data-color="green">
                                    <div class="color-preview green-preview"></div>
                                    <h4>Green</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="color-error-message" class="alert alert-danger" style="margin-top: 20px; display: none;">
                        Please select a color option
                    </div>
                    @error('selected_color')
                    <div class="alert alert-danger" style="margin-top: 20px;">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-secondary btn-background-img">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function() {
        // Ensure Disclaimer Modal is shown on page load
        $('#disclaimerModal').modal('show');

        // Handle Continue button in Disclaimer Modal
        $('#continueButton').on('click', function() {
            $('#disclaimerModal').modal('hide');
        });

        // Show appropriate modal based on server-side errors
        var bettingAmountError = '{{ $errors->first("betting_amount") }}';
        var colorError = '{{ $errors->first("selected_color") }}';
        var roomCodeError = '{{ $errors->first("room_code") }}';

        if (bettingAmountError) {
            $('#disclaimerModal').modal('hide');
            $('#newGameModal').modal('show');
        } else if (colorError) {
            $('#disclaimerModal').modal('hide');
            $('#colorSelectionModal').modal('show');
        } else if (roomCodeError) {
            $('#disclaimerModal').modal('hide');
            $('#joinGameModal').modal('show');
        }

        // Handle box selection in New Game Modal
        const boxes = document.querySelectorAll('.new-game-modal .box');
        const errorMessage = document.getElementById('error-message');
        const bettingAmountInput = document.getElementById('betting_amount');

        boxes.forEach(box => {
            box.addEventListener('click', () => {
                bettingAmountInput.value = box.dataset.price;
                boxes.forEach(b => b.style.background = '');
                box.style.background = '#2f9383fa';
                errorMessage.style.display = 'none';
            });
        });

        // Handle New Game Modal form submission
        document.getElementById('box-form').addEventListener('submit', function(event) {
            event.preventDefault();
            const bettingAmount = bettingAmountInput.value;

            if (!bettingAmount) {
                errorMessage.style.display = 'block';
                errorMessage.textContent = 'Please select a price';
                document.getElementById('second-error').style.display = 'none';
            } else {
                errorMessage.style.display = 'none';
                document.getElementById('color_betting_amount').value = bettingAmount;
                // Wait for modal to fully hide before showing the next
                $('#newGameModal').one('hidden.bs.modal', function() {
                    $('#colorSelectionModal').modal('show');
                });
                $('#newGameModal').modal('hide');
            }
        });

        // Handle color selection in Color Selection Modal
        const colorOptions = document.querySelectorAll('.color-option');
        const selectedColorInput = document.getElementById('selected_color');
        const colorErrorMessage = document.getElementById('color-error-message');
        const colorForm = document.getElementById('color-selection-form');

        // Load saved color preference from localStorage
        const savedColor = localStorage.getItem('game_color_preference');
        if (savedColor) {
            const savedOption = document.querySelector(`.color-option[data-color="${savedColor}"]`);
            if (savedOption) {
                savedOption.classList.add('selected');
                selectedColorInput.value = savedColor;
            }
        }

        // Handle color selection
        colorOptions.forEach(option => {
            option.addEventListener('click', function() {
                colorOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                const selectedColor = this.getAttribute('data-color');
                selectedColorInput.value = selectedColor;
                localStorage.setItem('game_color_preference', selectedColor);
                colorErrorMessage.style.display = 'none';
            });
        });

        // Handle Color Selection Modal form submission
        colorForm.addEventListener('submit', function(event) {
            const selectedColor = selectedColorInput.value;
            if (!selectedColor) {
                event.preventDefault();
                colorErrorMessage.style.display = 'block';
                colorErrorMessage.textContent = 'Please select a color option';
            }
        });

        // Function to get selected game color
        function getSelectedGameColor() {
            return localStorage.getItem('game_color_preference');
        }
    });
</script>
@endpush
@endsection