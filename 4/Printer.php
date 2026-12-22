<?php
class Printer
{
    private int $printed = 0;
    private int $replacements = 0;
    private int $errors = 0;

    private string $model;
    private int $paper;
    private int $ink;

    public function __construct(string $model, int $paper = 0, int $ink = 100)
    {
        $this->model = $model;
        $this->paper = $paper;
        $this->ink = $ink;
        if ($paper < 0 || $paper > 100 || $ink < 0 || $ink > 100) {
            throw new InvalidArgumentException('Допустимые значения от 0 до 100.');
        }
    }

    private function reject(string $reason): string
    {
        $this->errors++;
        return "<strong class='error'>$reason</strong>";
    }

    public function printPages(int $pages): string
    {
        if ($pages <= 0) {
            return $this->reject('Число страниц должно быть положительным.');
        }
        if ($pages > $this->paper) {
            return $this->reject('Не хватает бумаги.');
        }
        if ($pages > $this->ink) {
            return $this->reject('Не хватает краски.');
        }
        // До этого места доходим только после всех проверок.
        $this->paper -= $pages;
        $this->ink -= $pages;
        $this->printed += $pages;
        return 'Напечатано.';
    }

    public function addPaper(int $count): string
    {
        if ($count <= 0) {
            return $this->reject('Добавьте хотя бы один лист.');
        }
        if ($this->paper + $count > 100) {
            return $this->reject('В лоток помещается только 100 листов.');
        }
        $this->paper += $count;
        return 'Бумага добавлена.';
    }

    public function replaceCartridge(): string
    {
        $this->ink = 100;
        $this->replacements++;
        return 'Картридж заменён.';
    }

    public function ready(): bool
    {
        return $this->paper > 0 && $this->ink > 0;
    }

    public function status(): string
    {
        return "Листов $this->paper · Краска $this->ink%";
    }

    public function describe(): string
    {
        return htmlspecialchars($this->model) . ' — ' . $this->status();
    }

    public function show(): void
    {
        $color = $this->ink < 10 ? 'low' : '';
        $ready = $this->ready() ? 'да' : 'нет';
        echo "<div class='card'><b>{$this->describe()}</b>
              <div class='bar'><div class='$color' style='width:$this->ink%'></div></div>
              Готов к печати — $ready<br>Напечатано страниц — $this->printed<br>
              Замен картриджа — $this->replacements<br>Ошибок — $this->errors</div>";
    }
}
