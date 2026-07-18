<?php
/**
 * Classe RendezVous — Programmation Orientée Objet
 */
class RendezVous {
    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private string $service;
    private string $date;
    private string $heure;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $telephone,
        string $service,
        string $date,
        string $heure
    ) {
        $this->id         = $id;
        $this->nom        = $nom;
        $this->prenom     = $prenom;
        $this->telephone  = $telephone;
        $this->service    = $service;
        $this->date       = $date;
        $this->heure      = $heure;
    }

    // GETTERS
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getTelephone(): string { return $this->telephone; }
    public function getService(): string { return $this->service; }
    public function getDate(): string { return $this->date; }
    public function getHeure(): string { return $this->heure; }

    // SETTERS
    public function setNom(string $nom): void { $this->nom = htmlspecialchars(trim($nom)); }
    public function setPrenom(string $prenom): void { $this->prenom = htmlspecialchars(trim($prenom)); }
    public function setTelephone(string $telephone): void { $this->telephone = htmlspecialchars(trim($telephone)); }
    public function setService(string $service): void { $this->service = htmlspecialchars(trim($service)); }
    public function setDate(string $date): void { $this->date = htmlspecialchars(trim($date)); }
    public function setHeure(string $heure): void { $this->heure = htmlspecialchars(trim($heure)); }

    // Serialisation JSON
    public function toArray(): array {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'telephone' => $this->telephone,
            'service' => $this->service,
            'date' => $this->date,
            'heure' => $this->heure,
        ];
    }

    // Deserialisation
    public static function fromArray(array $data): RendezVous {
        return new RendezVous(
            (int)($data['id'] ?? 0),
            htmlspecialchars($data['nom'] ?? ''),
            htmlspecialchars($data['prenom'] ?? ''),
            htmlspecialchars($data['telephone'] ?? ''),
            htmlspecialchars($data['service'] ?? ''),
            htmlspecialchars($data['date'] ?? ''),
            htmlspecialchars($data['heure'] ?? '')
        );
    }
}
?>

