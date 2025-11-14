@extends('consumer.consumerlayout')

@section('content')

<!-- Bootstrap & Font Awesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>

<style>
  html, body {
    height: 100%;
    margin: 0;
    background-color: #f0f2f5;
    overflow: hidden;
  }

  .main-container {
    display: flex;
    height: 100vh;
    overflow: hidden;
  }

  .left-sidebar {
    width: 500px;
    font-family: 'Segoe UI', sans-serif;
    flex-shrink: 0;
    padding: 20px 10px 0 20px;
  }

  .left-sidebar .left-card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    padding: 25px; /* Increased padding for a larger area */
    font-size: 20px; /* Increased font size for better visibility */
    font-weight: 600;
    color: #14532d;
    border-left: 4px solid #198754;
    height: calc(100vh - 100px);
    display: flex;
    flex-direction: column; /* Stack content vertically */
    gap: 30px; /* Increased gap between content */
    text-align: center;
  }

  .main-feed {
    flex: 1;
    overflow-y: auto;
    height: 100vh;
    padding: 20px 0;
  }

  .main-feed-content {
    width: 100%;
    max-width: 800px;
    margin-left: calc((100vw - 640px - 1040px) / 2); /* centers feed next to sidebar */
    padding: 0 16px;
  }

  .main-feed::-webkit-scrollbar {
    width: 8px;
  }

  .main-feed::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 4px;
  }

  .status-wrapper {
    margin-bottom: 20px;
  }

  .status-box {
    background: #fff;
    border-radius: 10px;
    padding: 12px 16px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', sans-serif;
  }

  .status-box .top-row {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .status-box a img {
    width: 60px; /* Increased profile picture size */
    height: 60px; /* Increased profile picture size */
    border-radius: 50%;
    object-fit: cover;
  }

  .status-box input[type="text"] {
    flex-grow: 1;
    border: none;
    outline: none;
    background-color: #f0f2f5;
    border-radius: 25px;
    padding: 10px 16px;
    font-size: 15px;
    color: #050505;
    cursor: pointer;
  }

  /* Style for the shop names */
  .left-sidebar .left-card .shop-name {
    font-size: 22px; /* Increased shop name size */
    font-weight: 700;
    color: #198754;
  }

  @media (max-width: 768px) {
    .main-container {
      flex-direction: column;
    }

    .left-sidebar {
      width: 100%;
      padding: 10px;
      height: auto;
    }

    .left-sidebar .left-card {
      height: auto;
    }

    .main-feed-content {
      margin: 0 auto;
      padding: 0 15px;
    }
  }

  .reaction-wrapper {
    position: relative;
  }

  .reaction-icons {
    display: flex;
    position: absolute;
    top: -50px;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    border-radius: 30px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    padding: 6px 10px;
    gap: 10px;
    z-index: 10;
    transition: opacity 0.2s ease;
    opacity: 0;
    pointer-events: none;
  }

  .reaction-wrapper:hover .reaction-icons {
    opacity: 1;
    pointer-events: auto;
  }

  .reaction-icons i {
    font-size: 22px;
    cursor: pointer;
    transition: transform 0.2s ease;
  }

  .reaction-icons i:hover {
    transform: scale(1.3);
  }
</style>

<div class="main-container">
  <!-- Main Feed -->
  <div class="main-feed">
    <div class="main-feed-content">
      <!-- Status Box -->
      <div class="status-wrapper">
        <div class="status-box">
          <div class="top-row">
            <a href="{{ url('/consumer/profile') }}">
              <img src="{{ session('profile_pic') ?? asset('img/profile.png') }}" alt="Profile Picture">
            </a>
            <input type="text" placeholder="What's on your mind, {{ session('username') ?? 'Guest' }}?" data-bs-toggle="modal" data-bs-target="#createPostModal" readonly />
          </div>
        </div>
      </div>

      <!-- Posts -->
      @include('consumer.post-content')
    </div>
  </div>
</div>

@include('consumer.modals-and-scripts')

@endsection
