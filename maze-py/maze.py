import random

# Ukuran labirin 16x16
SIZE = 16

# Membuat labirin dengan batas luar
def create_maze():
    maze = [['#' if i == 0 or i == SIZE-1 or j == 0 or j == SIZE-1 else ' ' for j in range(SIZE)] for i in range(SIZE)]
    
    # Mengisi beberapa dinding di dalam labirin secara acak
    for i in range(1, SIZE-1):
        for j in range(1, SIZE-1):
            if random.choice([True, False]):
                maze[i][j] = '#'
    
    # Tempatkan posisi awal (S) dan akhir (E)
    maze[1][1] = 'S'  # Start
    maze[SIZE-2][SIZE-2] = 'E'  # End
    return maze

# Menampilkan labirin
def print_maze(maze):
    for row in maze:
        print(' '.join(row))

# Pergerakan peserta di labirin
def move_player(maze, pos, move):
    x, y = pos
    if move == 'w' and maze[x-1][y] != '#':
        x -= 1
    elif move == 's' and maze[x+1][y] != '#':
        x += 1
    elif move == 'a' and maze[x][y-1] != '#':
        y -= 1
    elif move == 'd' and maze[x][y+1] != '#':
        y += 1
    return (x, y)

# Main game loop
def main():
    maze = create_maze()
    player_pos = (1, 1)  # Posisi awal
    while player_pos != (SIZE-2, SIZE-2):  # Selama belum mencapai titik akhir
        maze[player_pos[0]][player_pos[1]] = 'P'  # Player
        print_maze(maze)
        maze[player_pos[0]][player_pos[1]] = ' '  # Menghapus jejak setelah move
        
        move = input("Masukkan pergerakan (w: atas, s: bawah, a: kiri, d: kanan): ").lower()
        player_pos = move_player(maze, player_pos, move)
    
    print("Selamat! Anda telah menyelesaikan labirin.")

if __name__ == "__main__":
    main()
