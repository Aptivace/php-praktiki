<?php
interface Flyable
{
    public function rise(int $meters): void;
    public function altitude(): int;
}

// Один и тот же код полёта используют три разных класса.
trait Flight
{
    private int $height = 0;

    public function rise(int $meters): void
    {
        if ($meters < 0) {
            throw new InvalidArgumentException('Нужна положительная высота.');
        }
        $this->height += $meters;
    }

    public function altitude(): int
    {
        return $this->height;
    }
}

class Balloon implements Flyable
{
    use Flight;
}

abstract class Monster
{
    protected string $name;
    protected int $strength;
    protected int $health;

    public function __construct(string $name, int $strength, int $health)
    {
        $this->name = $name;
        $this->strength = $strength;
        $this->health = $health;
    }

    public function takeDamage(int $damage): void
    {
        $this->health = max(0, $this->health - max(0, $damage));
    }

    // Каждый вид монстра задаёт свою награду и редкость.
    abstract public function reward(): int;
    abstract public function rarity(): string;

    public function show(): void
    {
        echo "<div class='card'><b>".htmlspecialchars($this->name)."</b>
              <br>Сила $this->strength<br>Здоровье $this->health</div>";
    }

    public function describe(): void
    {
        $style = $this->rarity() === 'легендарный' ? 'legend' : '';
        echo "<p class='$style'>".htmlspecialchars($this->name)." · {$this->rarity()} · {$this->reward()} опыта</p>";
    }
}

class Zombie extends Monster
{
    private int $speed;

    public function __construct(string $name, int $strength, int $health, int $speed)
    {
        parent::__construct($name, $strength, $health);
        $this->speed = $speed;
    }

    public function groan(): string
    {
        return "Зомби стонет и идёт со скоростью $this->speed м/с.";
    }

    public function reward(): int
    {
        return $this->strength * 2;
    }

    public function rarity(): string
    {
        return 'обычный';
    }

}

class Dragon extends Monster implements Flyable
{
    use Flight;

    private string $color;

    public function __construct(string $name, int $strength, int $health, string $color)
    {
        parent::__construct($name, $strength, $health);
        $this->color = $color;
    }

    public function breathe(): string
    {
        return 'Дракон выдыхает пламя.';
    }

    public function reward(): int
    {
        return $this->strength * 10;
    }

    public function rarity(): string
    {
        return 'легендарный';
    }


    public function show(): void
    {
        // Сначала обычная карточка монстра, затем цвет пламени.
        parent::show();
        $color = htmlspecialchars($this->color);
        echo "<div class='circle' style='background:$color;width:32px;height:32px'></div>";
    }
}

class Slime extends Monster
{
    private float $size;

    public function __construct(string $name, int $strength, int $health, float $size)
    {
        parent::__construct($name, $strength, $health);
        $this->size = $size;
    }

    public function shrink(): void
    {
        $this->size /= 2;
    }

    public function reward(): int
    {
        return 5;
    }

    public function rarity(): string
    {
        return 'обычный';
    }


    public function show(): void
    {
        echo "<div class='circle' style='width:{$this->size}px;height:{$this->size}px;background:green'></div>";
    }
}

class Bat extends Monster implements Flyable
{
    use Flight;
    public function reward(): int
    {
        return $this->strength * 3;
    }

    public function rarity(): string
    {
        return 'редкий';
    }

}
