 <!-- Livre 1 - Dune -->
                <div class="loan-item catalog-item">
                    <div class="book-info">
                        <div class="book-cover cover-dune">
                            <i class="fas fa-sun"></i>
                        </div>
                        <div class="book-details">
                            <div class="book-title">{{ $book->title }}</div>
                            <div class="book-author">{{ $book->author }}</div>
                            <div class="book-category">{{ $book->isbn }}</div>
                            <div class="stock">3 exemplaires</div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1.25rem; flex-wrap: wrap;">
                        <div class="status disponible">Disponible</div>
                        <a href="{{ route('book.reservation', $book) }}" class="btn-emprunter">Emprunter</a>
                        
                    </div>
                </div>