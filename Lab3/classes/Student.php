<?php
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

    // Constructor
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName  = $fullName;
        $this->gender    = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss  = $scoreCss;
        $this->scorePhp  = $scorePhp;
    }

    // ======= Methods =======

    /** Tính tổng điểm */
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    /** Tuổi dựa trên năm sinh */
    public function getAge(): int
    {
        return (int) date("Y") - $this->birthYear;
    }

    /** Điểm trung bình 3 môn */
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    /** Xếp loại dựa trên điểm trung bình */
    public function getRank(): string
    {
        $avg = $this->getAverage();
        if ($avg >= 9.0) return "Xuất sắc";
        if ($avg >= 8.0) return "Giỏi";
        if ($avg >= 6.5) return "Khá";
        if ($avg >= 5.0) return "Trung bình";
        return "Yếu";
    }

    /** Học bổng: ĐTB >= 8.0 và không môn nào dưới 6.5 */
    public function getScholarship(): string
    {
        $minScore = min($this->scoreHtml, $this->scoreCss, $this->scorePhp);
        return ($this->getAverage() >= 8.0 && $minScore >= 6.5) ? "Có" : "Không";
    }

    /** Hiển thị 1 dòng <tr> trong bảng */
    public function showInfo(): void
    {
        echo "
        <tr>
            <td>{$this->studentId}</td>
            <td>{$this->fullName}</td>
            <td>{$this->gender}</td>
            <td>{$this->birthYear}</td>
            <td>{$this->getAge()}</td>
            <td>{$this->scoreHtml}</td>
            <td>{$this->scoreCss}</td>
            <td>{$this->scorePhp}</td>
            <td>{$this->getTotalScore()}</td>
            <td>{$this->getRank()}</td>
            <td>{$this->getScholarship()}</td>
        </tr>
        ";
    }
}
