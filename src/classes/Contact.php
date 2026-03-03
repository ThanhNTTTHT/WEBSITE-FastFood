<?php



use PDO;

class Contact
{
  private ?PDO $db;
  public int $id = -1;
  public $email;
  public $name;
  public $pass;

  public function __construct(?PDO $pdo)
  {
    $this->db = $pdo;
  }

  public function fill(array $data): Contact
  {
    // $this->name = $data['id'] ?? '';
    $this->email = $data['email'] ?? '';
    $this->name = $data['name'] ?? '';
    $this->pass = $data['pass'] ?? '';
    return $this;
  }

  public function validate(array $data): array
  {
    $errors = [];

    $email = trim($data['email'] ?? '');
    if (!$email) {
      $errors['email'] = 'Invalid name.';
    }

    $name = trim($data['name'] ?? '');
    if (!$name) {
      $errors['name'] = 'Invalid name.';
    }

    $pass = trim($data['pass'] ?? '');
    if (strlen($pass) > 8) {
      $errors['pass'] = 'Notes must be at most 8 characters.';
    }

    return $errors;
  }

  public function all(): array
  {
    $contacts = [];
    $statement = $this->db->prepare('select * from users');
    $statement->execute();
    while ($row = $statement->fetch()) {
      $contact = new Contact($this->db);
      $contact->fillFromDbRow($row);
      $contacts[] = $contact;
    }
    return $contacts;
  }

  protected function fillFromDbRow(array $row): Contact
  {
    $this->id = $row['id'];
    $this->name = $row['email'];
    $this->name = $row['name'];
    $this->pass = $row['pass'];
    return $this;
  }

  public function count(): int
  {
    $statement = $this->db->prepare('select count(*) from users');
    $statement->execute();
    return $statement->fetchColumn();
  }

  public function paginate(int $offset = 0, int $limit = 10): array
  {
    $contacts = [];
    $statement = $this->db->prepare('select * from users   limit :offset, :limit');
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();
    while ($row = $statement->fetch()) {
      $contact = new Contact($this->db);
      $contact->fillFromDbRow($row);
      $contacts[] = $contact;
    }
    return $contacts;
  }

  public function save(): bool
  {
    $result = false;
    if ($this->id >= 0) {
      $statement = $this->db->prepare(
        'update contacts set email = :email, name = :name, pass = :pass, where id = :id'
      );
      $result = $statement->execute([
        'email' => $this->email,
        'name' => $this->name,
        'pass' => $this->pass,
        'id' => $this->id
      ]);
    } else {
      $statement = $this->db->prepare(
        'insert into contacts (email, name, pass) values (:email, :name, :pass)'
      );
      $result = $statement->execute([
        'email' => $this->email,
        'name' => $this->name,
        'pass' => $this->pass,
      ]);
      if ($result) {
        $this->id = $this->db->lastInsertId();
      }
    }
    return $result;
  }

  public function find(int $id): ?Contact
  {
    $statement = $this->db->prepare('select * from contacts where id = :id');
    $statement->execute(['id' => $id]);
    if ($row = $statement->fetch()) {
      $this->fillFromDbRow($row);
      return $this;
    }
    return null;
  }

  public function delete(): bool
  {
    $statement = $this->db->prepare('delete from contacts where id = :id');
    return $statement->execute(['id' => $this->id]);
  }

  function addProduct($name, $price, $image, $description, $PDO)
  {
    $stmt = $PDO->prepare("INSERT INTO products (name, price, image, description) VALUES (:name, :price, :image, :description)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':image', $image);
    $stmt->bindParam(':description', $description);

    return $stmt->execute();
  }
  function getAllProducts($PDO)
  {
    $stmt = $PDO->prepare("SELECT * FROM products");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  function updateProduct($id, $name, $price, $image, $description, $PDO)
  {
    $stmt = $PDO->prepare("UPDATE products SET name = :name, price = :price, image = :image, description = :description WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':image', $image);
    $stmt->bindParam(':description', $description);

    return $stmt->execute();
  }
  function deleteProduct($id, $PDO)
  {
    $stmt = $PDO->prepare("DELETE FROM products WHERE id = :id");
    $stmt->bindParam(':id', $id);
    return $stmt->execute();
  }
}
