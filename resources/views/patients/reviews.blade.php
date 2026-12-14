
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews - LLCC3rd Healthcare</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
         
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
            padding-bottom: 100px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            opacity: 0.95;
            font-size: 18px;
            font-weight: 300;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
            position: relative;
            z-index: 1;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .section-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .section-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .section-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .section-header h2 {
            font-size: 24px;
            margin-bottom: 8px;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .section-header p {
            opacity: 0.9;
            font-size: 14px;
            position: relative;
            z-index: 2;
        }

        .section-body {
            padding: 30px;
        }

        .appointment-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid #e8eaed;
            transition: all 0.3s ease;
        }

        .appointment-card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .doctor-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            font-weight: 600;
        }

        .doctor-details h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .doctor-details p {
            color: #666;
            font-size: 14px;
            margin-bottom: 3px;
        }

        .appointment-date {
            text-align: right;
        }

        .appointment-date strong {
            display: block;
            color: #333;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .appointment-date span {
            color: #666;
            font-size: 13px;
        }

        .review-form {
            margin-top: 20px;
            padding: 20px;
            background: white;
            border-radius: 12px;
            border: 2px solid #e8eaed;
        }

        .review-form h4 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }

        .rating-input {
            margin-bottom: 15px;
        }

        .rating-input label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .star-rating {
            display: flex;
            gap: 5px;
            direction: rtl;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 28px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
            margin: 0;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input[type="radio"]:checked ~ label {
            color: #ffc107;
        }

        .star-rating input[type="radio"]:checked ~ label {
            color: #ffc107;
        }

        .comment-input {
            margin-bottom: 15px;
        }

        .comment-input label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .comment-input textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e8eaed;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Roboto', sans-serif;
            resize: vertical;
            min-height: 100px;
            transition: border-color 0.3s ease;
        }

        .comment-input textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .review-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid #e8eaed;
            transition: all 0.3s ease;
        }

        .review-card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .review-rating {
            display: flex;
            gap: 3px;
            margin-bottom: 10px;
        }

        .review-rating .star {
            color: #ffc107;
            font-size: 18px;
        }

        .review-rating .star.empty {
            color: #ddd;
        }

        .review-comment {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 10px;
        }

        .review-date {
            color: #999;
            font-size: 12px;
        }

        .no-reviews {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-reviews i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
            color: #667eea;
        }

        .no-reviews h3 {
            margin-bottom: 10px;
            color: #333;
            font-size: 20px;
        }

        .no-reviews p {
            font-size: 14px;
            opacity: 0.7;
        }

        .edit-review-btn {
            background: #ffc107;
            color: #212529;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .edit-review-btn:hover {
            background: #e0a800;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 24px;
            }

            .header p {
                font-size: 16px;
            }

            .main-content {
                padding: 20px 15px;
            }

            .section-body {
                padding: 20px;
            }

            .appointment-header {
                flex-direction: column;
            }

            .appointment-date {
                text-align: left;
            }

            .doctor-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-star"></i> My Reviews</h1>
            <p>Share your experience and help others make informed decisions</p>
        </div>
    </div>

    <div class="main-content">

        @if(session('message'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('message') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Completed Appointments -->
        <div class="section-container">
            <div class="section-header">
                <h2><i class="fas fa-calendar-check"></i> Completed Appointments</h2>
                <p>Rate and review your completed appointments</p>
            </div>

            <div class="section-body">

                @forelse($completedAppointments as $appointment)

                    <div class="appointment-card">
                        <div class="appointment-header">
                            <div class="doctor-info">
                                <div class="doctor-avatar">
                                    {{ strtoupper(substr($appointment->doctor_first_name, 0, 1) . substr($appointment->doctor_last_name, 0, 1)) }}
                                </div>

                                <div class="doctor-details">
                                    <h3>
                                        Dr. {{ $appointment->doctor_first_name }}
                                        {{ $appointment->doctor_last_name }}
                                    </h3>

                                    <p>
                                        <i class="fas fa-stethoscope"></i>
                                        {{ $appointment->category_name }}
                                    </p>

                                    <p>
                                        <i class="fas fa-calendar"></i>
                                        {{ date('l, F j, Y', strtotime($appointment->appointment_date)) }}
                                    </p>

                                    <p>
                                        <i class="fas fa-clipboard-list"></i>
                                        {{ ucwords(str_replace('_', ' ', $appointment->appointment_type)) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($appointment->review_id)

                            <div class="review-form" style="background: #f8f9fa;">
                                <h4>
                                    <i class="fas fa-check-circle" style="color: #28a745;"></i>
                                    Your Review
                                </h4>

                                <div class="review-rating">
                                    @for($i = 5; $i >= 1; $i--)
                                        <span class="star {{ $i <= (int)$appointment->review_rating ? '' : 'empty' }}">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    @endfor
                                </div>

                                @if($appointment->review_comment)
                                    <div class="review-comment">
                                        {!! nl2br(e($appointment->review_comment)) !!}
                                    </div>
                                @endif
                            </div>

                        @else

                            <div class="review-form">
                                <h4>Write a Review</h4>

                                <form method="POST" action="{{ route('patient.reviews.store') }}">
                                    @csrf

                                    <input type="hidden"
                                           name="appointment_id"
                                           value="{{ $appointment->id }}">

                                    <div class="rating-input">
                                        <label>Rating *</label>

                                        <div class="star-rating">
                                            @for($i = 5; $i >= 1; $i--)
                                                <input type="radio"
                                                       name="rating"
                                                       id="rating{{ $i }}_{{ $appointment->id }}"
                                                       value="{{ $i }}"
                                                       required>

                                                <label for="rating{{ $i }}_{{ $appointment->id }}">
                                                    <i class="fas fa-star"></i>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>

                                    <div class="comment-input">
                                        <label for="comment_{{ $appointment->id }}">
                                            Comment (Optional)
                                        </label>

                                        <textarea name="comment"
                                                  id="comment_{{ $appointment->id }}"
                                                  placeholder="Share your experience with this doctor..."></textarea>
                                    </div>

                                    <button type="submit" class="btn">
                                        <i class="fas fa-paper-plane"></i>
                                        Submit Review
                                    </button>
                                </form>
                            </div>

                        @endif
                    </div>

                @empty

                    <div class="no-reviews">
                        <i class="fas fa-calendar-times"></i>
                        <h3>No Completed Appointments</h3>
                        <p>You don't have any completed appointments to review yet.</p>
                    </div>

                @endforelse

            </div>
        </div>

        <!-- All Reviews -->
        <div class="section-container">
            <div class="section-header">
                <h2><i class="fas fa-list"></i> All My Reviews</h2>
                <p>View all your submitted reviews</p>
            </div>

            <div class="section-body">

                @forelse($allReviews as $review)

                    <div class="review-card">
                        <div class="review-header">
                            <div>
                                <h3 style="margin-bottom: 10px; color: #333;">
                                    Dr. {{ $review->doctor_first_name }}
                                    {{ $review->doctor_last_name }}
                                </h3>

                                <p style="color: #666; font-size: 14px; margin-bottom: 5px;">
                                    <i class="fas fa-stethoscope"></i>
                                    {{ $review->category_name }}
                                </p>

                                <p style="color: #666; font-size: 13px;">
                                    <i class="fas fa-calendar"></i>
                                    {{ date('l, F j, Y', strtotime($review->appointment_date)) }}
                                    -
                                    {{ ucwords(str_replace('_', ' ', $review->appointment_type)) }}
                                </p>
                            </div>

                            <div class="review-date">
                                {{ date('M j, Y', strtotime($review->created_at)) }}
                            </div>
                        </div>

                        <div class="review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star {{ $i <= (int)$review->rating ? '' : 'empty' }}">
                                    <i class="fas fa-star"></i>
                                </span>
                            @endfor
                        </div>

                        @if($review->comment)
                            <div class="review-comment">
                                {!! nl2br(e($review->comment)) !!}
                            </div>
                        @endif

                        <div style="margin-top: 15px;">
                            <button type="button"
                                    class="edit-review-btn"
                                    onclick='editReviewByAppointment(
                                        @json($review->appointment_id),
                                        @json((int)$review->rating),
                                        @json($review->comment ?? "")
                                    )'>
                                <i class="fas fa-edit"></i>
                                Edit Review
                            </button>
                        </div>
                    </div>

                @empty

                    <div class="no-reviews">
                        <i class="fas fa-star"></i>
                        <h3>No Reviews Yet</h3>
                        <p>You haven't submitted any reviews yet. Complete an appointment to leave a review!</p>
                    </div>

                @endforelse

            </div>
        </div>

    </div>

    <!-- Edit Review Modal -->
    <div id="editReviewModal"
         style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">

        <div style="background: white; border-radius: 20px; padding: 30px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: #333; font-size: 20px;">
                    <i class="fas fa-edit"></i> Edit Review
                </h3>

                <button type="button"
                        onclick="closeEditModal()"
                        style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST"
                  action="{{ route('patient.reviews.store') }}"
                  id="editReviewForm">

                @csrf

                <input type="hidden"
                       name="appointment_id"
                       id="edit_appointment_id">

                <div class="rating-input">
                    <label>Rating *</label>

                    <div class="star-rating" id="edit_star_rating">
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio"
                                   name="rating"
                                   id="edit_rating{{ $i }}"
                                   value="{{ $i }}"
                                   required>

                            <label for="edit_rating{{ $i }}">
                                <i class="fas fa-star"></i>
                            </label>
                        @endfor
                    </div>
                </div>

                <div class="comment-input">
                    <label for="edit_comment">Comment (Optional)</label>
                    <textarea name="comment"
                              id="edit_comment"
                              placeholder="Share your experience with this doctor..."></textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Update Review
                    </button>

                    <button type="button"
                            onclick="closeEditModal()"
                            class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function editReview(appointmentId, currentRating, currentComment) {
            document.getElementById('edit_appointment_id').value = appointmentId;

            document.querySelectorAll('#edit_star_rating input[name="rating"]')
                .forEach(input => input.checked = false);

            const ratingInput = document.getElementById('edit_rating' + currentRating);

            if (ratingInput) {
                ratingInput.checked = true;
            }

            document.getElementById('edit_comment').value = currentComment || '';
            document.getElementById('editReviewModal').style.display = 'flex';
        }

        function editReviewByAppointment(appointmentId, currentRating, currentComment) {
            editReview(appointmentId, currentRating, currentComment);
        }

        function closeEditModal() {
            document.getElementById('editReviewModal').style.display = 'none';
        }

        document.getElementById('editReviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(message) {
                message.style.display = 'none';
            });
        }, 5000);
    </script>

     @include('patients.bottom_nav')
</body>
</html>
