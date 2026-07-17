<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Report Issue Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container-main {
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .page-header h1 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #7f8c8d;
            font-size: 16px;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .filter-section {
            margin-bottom: 30px;
        }

        .filter-section label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            display: block;
        }

        .filter-section select {
            width: 100%;
            max-width: 300px;
            padding: 10px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .filter-section select:hover,
        .filter-section select:focus {
            border-color: #667eea;
            outline: none;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #ecf0f1;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            display: block;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #667eea;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        }

        .card h4 {
            color: #2c3e50;
            margin: 15px 0 10px 0;
            font-weight: 600;
        }

        .card-category {
            display: inline-block;
            background: #ecf0f1;
            color: #34495e;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .no-results {
            text-align: center;
            padding: 40px 20px;
            color: #95a5a6;
        }

        h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .text-muted-custom {
            color: #95a5a6;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-main">
        <div class="page-header">
            <h1><i class="bi bi-headset"></i> Report an Issue</h1>
            <p>Select a service to report a complaint</p>
        </div>

        <div class="form-container">
            <h3>What service is this about?</h3>
            <p class="text-muted-custom">Please select the service you need help with:</p>

            <div class="filter-section">
                <label for="categoryFilter"><b>Filter by Category</b></label>
                <select id="categoryFilter">
                    <option value="all">All Categories</option>
                    <option value="Payment">Payment</option>
                    <option value="Receipt">Receipt</option>
                    <option value="User Management">User Management</option>
                </select>
            </div>

            <div class="card-container" id="cardContainer">
                @forelse ($Services as $service)
                    <div class="card" data-category="{{ $service['category'] }}">
                        <i class="bi bi-briefcase" style="font-size: 2rem; color: #667eea;"></i>
                        <h4>{{ $service['name'] }}</h4>
                        <span class="card-category">{{ $service['category'] }}</span>
                    </div>
                @empty
                    <div class="alert alert-info w-100">
                        <i class="bi bi-info-circle"></i>
                        No services available at the moment.
                    </div>
                @endforelse
            </div>
            <div id="noResults" class="no-results" style="display: none;">
                <i class="bi bi-search" style="font-size: 2rem;"></i>
                <p>No services match the selected category</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("categoryFilter").addEventListener("change", function () {
            let selected = this.value;
            let cards = document.querySelectorAll(".card");
            let visibleCount = 0;

            cards.forEach(function(card) {
                let category = card.getAttribute("data-category");

                if (selected === "all" || category === selected) {
                    card.style.display = "block";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            // Show/hide no results message
            let noResults = document.getElementById("noResults");
            if (visibleCount === 0) {
                noResults.style.display = "block";
            } else {
                noResults.style.display = "none";
            }
        });
    </script>
</body>
</html>
