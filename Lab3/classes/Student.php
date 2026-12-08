<?php
/**
 * Lớp quản lý thông tin sinh viên.
 */
class Student
{
    // Properties
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    public string $className; // Lớp (bổ sung để phục vụ chức năng tìm kiếm ở Câu H)

    // Constructor
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp,
        string $className = ''
    ) {
        $this->studentId = $studentId;
        $this->fullName  = $fullName;
        $this->gender    = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss  = $scoreCss;
        $this->scorePhp  = $scorePhp;
        $this->className = $className;
    }

    // ======= Methods =======

    /**
     * Tính tổng điểm
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml
            + $this->scoreCss
            + $this->scorePhp;
    }

    /**
     * Tuổi của sinh viên dựa trên năm sinh
     * @return int
     */
    public function getAge(): int
    {
        return (int) date('Y') - $this->birthYear;
    }

    /**
     * Điểm trung bình của 3 môn
     * @return float
     */
    public function getAverage(): float
    {
        return $this->getTotalScore() / 3;
    }

    /**
     * Xếp loại dựa trên điểm trung bình (gọi lại getAverage())
     * @return string
     */
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        }

        return "Yếu";
    }

    /**
     * Điều kiện học bổng: điểm trung bình >= 8.0 và không có môn nào dưới 6.5
     * @return bool
     */
    public function getScholarship(): bool
    {
        $minScore = min($this->scoreHtml, $this->scoreCss, $this->scorePhp);

        return $this->getAverage() >= 8.0 && $minScore >= 6.5;
    }

    /**
     * Hiển thị thông tin sinh viên trên 1 dòng <tr>...</tr>
     * (các thẻ <table>, <thead>, <tbody> do trang gọi tạo ra)
     */
    public function showInfo(): void
    {
        $rank = $this->getRank();
        $rankClass = [
            "Xuất sắc"   => "bg-success",
            "Giỏi"       => "bg-primary",
            "Khá"        => "bg-info text-dark",
            "Trung bình" => "bg-warning text-dark",
            "Yếu"        => "bg-danger",
        ][$rank];

        $scholarship = $this->getScholarship()
            ? "<span class='badge bg-success'>Có</span>"
            : "<span class='badge bg-secondary'>Không</span>";

        $id     = htmlspecialchars($this->studentId);
        $name   = htmlspecialchars($this->fullName);
        $gender = htmlspecialchars($this->gender);
        $class  = htmlspecialchars($this->className);
        $total  = number_format($this->getTotalScore(), 1);

        echo "
            <tr>
                <td>{$id}</td>
                <td>{$name}</td>
                <td>{$gender}</td>
                <td>{$class}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$total}</td>
                <td>{$this->getAge()}</td>
                <td><span class='badge {$rankClass}'>{$rank}</span></td>
                <td>{$scholarship}</td>
            </tr>
        ";
    }
}
