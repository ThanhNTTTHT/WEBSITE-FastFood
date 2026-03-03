<?php

class Info
{
    private ?PDO $PDO;

    public int $id = -1;
    public int $user_id;
    public string $fullname;
    public string $phone;
    public ?string $address = null;
    public ?string $years = null;
    public ?string $avatar = null;

    public function __construct(PDO $PDO)
    {
        $this->PDO = $PDO;
    }

    public function loadByUserId(int $user_id): bool
    {
        $sql = "SELECT * FROM info WHERE user_id = :user_id";
        $stmt = $this->PDO->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $this->id = $result['id'];
            $this->user_id = $result['user_id'];
            $this->fullname = $result['fullname'] ?? ''; 
            $this->phone = $result['phone'] ?? ''; 
            $this->address = $result['address'] ?? null;
            $this->years = $result['years'] ?? null;
            $this->avatar = $result['avatar'] ?? null;
            return true;
        }
        return false;
    }

    public function update(): bool
    {
        if ($this->id === -1) {
            throw new Exception("không thể");
        }

        $sql = "UPDATE info 
                SET fullname = :fullname, phone = :phone, address = :address, years = :years, avatar = :avatar 
                WHERE id = :id"; 

        $stmt = $this->PDO->prepare($sql);

        return $stmt->execute([
            'fullname' => $this->fullname,
            'phone' => $this->phone,
            'address' => $this->address,
            'years' => $this->years,
            'avatar' => $this->avatar,
            'id' => $this->id  
        ]);
    }

    public function setInfo(string $fullname, string $phone, ?string $address, ?string $years, ?string $avatar)
    {
        $this->fullname = $fullname;
        $this->phone = $phone;
        $this->address = $address;
        $this->years = $years;
        $this->avatar = $avatar;
    }
    public function create(): bool
    {
        $sql = "INSERT INTO info (user_id, fullname, phone, address, years, avatar) 
                VALUES (?, ?, ?, ?, ?, ?)";
    
        $stmt = $this->PDO->prepare($sql);
        return $stmt->execute([
            $this->user_id,
            htmlspecialchars($this->fullname),
            htmlspecialchars($this->phone),
            htmlspecialchars($this->address),
            htmlspecialchars($this->years),
            htmlspecialchars($this->avatar),
        ]);
    }
    

    public function save(): bool
    {
        if ($this->id !== -1) {
            return $this->update(); 
        } else {
            $this->user_id = $_SESSION['user_id'];
            return $this->create(); 
        }
    }
}
