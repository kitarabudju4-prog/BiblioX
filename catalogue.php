<?php
session_start();
require 'connexion.php';

// API pour la recherche AJAX
if (isset($_GET['ajax']) && $_GET['ajax'] == 'search') {
    header('Content-Type: application/json');
    
    $search = isset($_GET['q']) ? trim($_GET['q']) : '';
    
    if (!empty($search)) {
        $stmt = $conn->prepare("SELECT * FROM books WHERE titre LIKE ? OR auteur LIKE ? LIMIT 30");
        $like = "%" . $search . "%";
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT * FROM books LIMIT 30");
    }
    
    $books = [];
    while ($book = $result->fetch_assoc()) {
        $books[] = $book;
    }
    
    echo json_encode($books);
    exit;
}

// Chargement initial des livres
$result = $conn->query("SELECT * FROM books LIMIT 30");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue</title>
    <link rel="stylesheet" href="style.css">
<!--     <style>
        .search-container {
            max-width: 500px;
            margin: 20px auto;
        }
        
        #search-input {
            width: 100%;
            padding: 12px 20px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 25px;
            outline: none;
            box-sizing: border-box;
        }
        
        #search-input:focus {
            border-color: #007bff;
        }
        
        .loader {
            text-align: center;
            padding: 10px;
            color: #666;
        }
        
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, 220px);
            grid-auto-rows: 320px;
            gap: 40px 40px;
            padding: 20px;
            justify-content: center;
            row-gap: 120px ;
        }
        
        .book-card {
            width: 250px;
            height: 320px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
        }
        
        .book-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .book-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        
        .no-cover {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            line-height: 1.4;
            box-sizing: border-box;
        }
        
        .no-cover .book-icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
        
        .search-status {
            text-align: center;
            padding: 10px;
            margin: 10px 0;
            background: #e3f2fd;
            border-radius: 6px;
            color: #1976d2;
        }
    </style> -->
</head>
<body class="catalogue-page">

    <div class="container">
        <h1>📚 Catalogue</h1>

        <nav>
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="catalogue.php">Catalogue</a></li>
                <li><a href="authenticate.php">Se connecter</a></li>
            </ul>
        </nav>

        <div class="search-container">
            <input type="text" id="search-input" placeholder="Rechercher un livre ou un auteur...">
            <div id="loader" class="loader" style="display: none;">🔍 Recherche...</div>
        </div>

        <div id="search-status" class="search-status" style="display: none;"></div>

        <div class="books-grid" id="books-grid">
            <?php if ($result->num_rows == 0): ?>
                <p class="no-results">Aucun livre disponible.</p>
            <?php else: ?>
                <?php while ($book = $result->fetch_assoc()): ?>
                    <div class="book-card" onclick="window.location.href='book.php?id=<?= $book['id'] ?>'">
                        <?php if (!empty($book['cover_url'])): ?>
                            <img src="<?= htmlspecialchars($book['cover_url']) ?>" alt="Couverture du livre">
                        <?php else: ?>
                            <div class="no-cover">
                                <div class="book-icon">📖</div>
                                <div><?= htmlspecialchars(substr($book['titre'], 0, 30)) ?><?= strlen($book['titre']) > 30 ? '...' : '' ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        let searchTimeout;
        const searchInput = document.getElementById('search-input');
        const loader = document.getElementById('loader');
        const booksGrid = document.getElementById('books-grid');
        const searchStatus = document.getElementById('search-status');

        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            clearTimeout(searchTimeout);
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => searchBooks(query), 300);
            } else if (query.length === 0) {
                searchBooks('');
                searchStatus.style.display = 'none';
            }
        });

        function searchBooks(query) {
            loader.style.display = 'block';
            
            fetch(`catalogue.php?ajax=search&q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(books => {
                    loader.style.display = 'none';
                    displayBooks(books, query);
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    loader.style.display = 'none';
                });
        }

        function displayBooks(books, query) {
            if (books.length === 0) {
                booksGrid.innerHTML = `<p class="no-results">Aucun livre trouvé${query ? ` pour "${query}"` : ''}</p>`;
                searchStatus.style.display = 'none';
            } else {
                booksGrid.innerHTML = books.map(book => {
                    if (book.cover_url) {
                        return `<div class="book-card" onclick="window.location.href='book.php?id=${book.id}'">
                                   <img src="${book.cover_url}" alt="Couverture du livre">
                                </div>`;
                    } else {
                        return `<div class="book-card" onclick="window.location.href='book.php?id=${book.id}'">
                                   <div class="no-cover">
                                       <div class="book-icon">📖</div>
                                       <div>${book.titre.substring(0, 30)}${book.titre.length > 30 ? '...' : ''}</div>
                                   </div>
                                </div>`;
                    }
                }).join('');
                
                if (query) {
                    searchStatus.innerHTML = `${books.length} livre(s) trouvé(s)`;
                    searchStatus.style.display = 'block';
                } else {
                    searchStatus.style.display = 'none';
                }
            }
        }
    </script>

</body>
</html>