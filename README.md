# Środowisko egzaminacyjne INF.03 (GitHub Codespaces)

Lekkie środowisko egzaminacyjne będące odpowiednikiem pakietu XAMPP (**Apache + PHP 8.2 + MariaDB + phpMyAdmin**) z automatycznym podglądem na żywo w Simple Browserze, wyłączonymi funkcjami AI, brakiem dodatkowych wtyczek oraz opcjonalnym programem **GIMP** uruchamianym na zawołanie.

## 1. Szybki start — włącz Codespaces Prebuilds

Aby środowisko uruchamiało się w kilka sekund zamiast budować obrazy od zera, włącz prebuild w ustawieniach repozytorium na GitHubie:

1. Przejdź do **Settings → Codespaces → Set up prebuild**.
2. Wybierz gałąź `main`.
3. Ustaw wyzwalacz (**Configuration**) na **On configuration change**.

## 2. Zachowanie baz danych MariaDB

Po zakończeniu pracy **zatrzymuj** Codespace (**Stop**) zamiast go usuwać (**Delete**). Zatrzymanie zachowuje wolumeny Dockera, w tym wszystkie utworzone i zaimportowane bazy danych w MariaDB.

## 3. Czysty profil VS Code (bez wtyczek)

Konfiguracja wyłącza funkcje AI oraz podpowiedzi Copilot, jednak VS Code może automatycznie doinstalować wtyczki z Twojego konta. Przed pracą nad arkuszem:

- wyłącz **Settings Sync** w VS Code **lub**
- przełącz się na czysty profil bez zainstalowanych rozszerzeń.

## 4. Praca z arkuszami, phpMyAdmin i połączenie z bazą

- Każdy arkusz egzaminacyjny umieszczaj w osobnym podfolderze w głównym katalogu repozytorium (np. `2024-czerwiec-01/`). Podgląd strony (port `80`) otwiera się automatycznie w Simple Browserze i odświeża samoczynnie po zapisaniu zmian.
- **phpMyAdmin** dostępny jest w zakładce **Ports** (etykieta **phpMyAdmin** — kliknij ikonę globusa *Open in Browser*).
- Połączenie z bazą z poziomu PHP działa identycznie jak w XAMPP (przez gniazdo uniksowe):
  ```php
  mysqli_connect('localhost', 'root', '', 'nazwa_bazy');
  ```

## 5. GIMP na zawołanie

GIMP nie uruchamia się domyślnie, aby nie obciążać zasobów Codespace'a. W razie potrzeby obróbki grafiki użyj terminala w VS Code:

- uruchomienie: `gimp-on`
- zatrzymanie: `gimp-off`

Po uruchomieniu otwórz port `3000` (etykieta **GIMP**) w zakładce **Ports** najlepiej w nowej karcie przeglądarki (**Open in Browser**), aby skróty klawiszowe działały poprawnie. Pliki z repozytorium są widoczne w GIMP-ie pod ścieżką `/config/arkusze`.