<?php  
/**
 * Class for handling Offer-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Offer extends Database {
    /**
     * Creates a new Offer.
     * @param int $user_id The ID of the user submitting the offer.
     * @param string $description The Offer description.
     * @param int $proposal_id The ID of the proposal.
     * @return int|false The ID of the newly created Offer or false on failure.
     */
    public function createOffer($user_id, $description, $proposal_id) {
        $sql = "INSERT INTO offers (user_id, description, proposal_id) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $description, $proposal_id]);
    }

    /**
     * Checks if a client (user) has already submitted an offer for a given proposal.
     * @param int $user_id The client user ID.
     * @param int $proposal_id The proposal ID.
     * @return bool True if an offer exists, false otherwise.
     */
    public function hasSubmittedOffer($user_id, $proposal_id) {
        $sql = "SELECT COUNT(*) FROM offers WHERE user_id = ? AND proposal_id = ?";
        $count = $this->executeScalar($sql, [$user_id, $proposal_id]);
        return $count > 0;
    }

    /**
     * Executes a query and returns a single scalar value.
     * @param string $sql The SQL query.
     * @param array $params Parameters for the query.
     * @return mixed The scalar value or false on failure.
     */
    public function executeScalar($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        if ($stmt->execute($params)) {
            return $stmt->fetchColumn();
        }
        return false;
    }

    /**
     * Retrieves Offers from the database.
     * @param int|null $offer_id The Offer ID to retrieve, or null for all Offers.
     * @return array
     */
    public function getOffers($offer_id = null) {
        if ($offer_id) {
            $sql = "SELECT * FROM offers WHERE offer_id = ?";
            return $this->executeQuerySingle($sql, [$offer_id]);
        }
        $sql = "SELECT * FROM offers JOIN fiverr_clone_users ON 
                offers.user_id = fiverr_clone_users.user_id 
                ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql);
    }

    public function getOffersByProposalID($proposal_id) {
        $sql = "SELECT 
                    offers.*, fiverr_clone_users.*, 
                    offers.date_added AS offer_date_added 
                FROM offers 
                JOIN fiverr_clone_users ON 
                    offers.user_id = fiverr_clone_users.user_id
                WHERE proposal_id = ? 
                ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql, [$proposal_id]);
    }

    /**
     * Updates an Offer.
     * @param string $description The new description.
     * @param int $offer_id The Offer ID to update.
     * @return int The number of affected rows.
     */
    public function updateOffer($description, $offer_id) {
        $sql = "UPDATE offers SET description = ? WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$description, $offer_id]);
    }

    /**
     * Deletes an Offer.
     * @param int $offer_id The Offer ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteOffer($offer_id) {
        $sql = "DELETE FROM offers WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$offer_id]);
    }
}
?>