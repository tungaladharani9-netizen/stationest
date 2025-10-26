<?php
class ContactController {
    private $contactModel;
    
    public function __construct($contactModel) {
        $this->contactModel = $contactModel;
    }
    
    public function getAllContacts() {
        try {
            $stmt = $this->contactModel->read();
            $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return ['success' => true, 'data' => $contacts];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching contacts: ' . $e->getMessage()];
        }
    }
    
    public function getContactById($id) {
        try {
            $this->contactModel->id = $id;
            if ($this->contactModel->readSingle()) {
                $contact = [
                    'id' => $this->contactModel->id,
                    'name' => $this->contactModel->name,
                    'email' => $this->contactModel->email,
                    'phone' => $this->contactModel->phone,
                    'message' => $this->contactModel->message,
                    'created_at' => $this->contactModel->created_at
                ];
                return ['success' => true, 'data' => $contact];
            } else {
                return ['success' => false, 'message' => 'Contact not found'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching contact: ' . $e->getMessage()];
        }
    }
    
    public function createContact($data) {
        try {
            // Validate required fields
            if (empty($data['name']) || empty($data['phone'])) {
                return ['success' => false, 'message' => 'Name and phone are required'];
            }
            
            $this->contactModel->name = $data['name'];
            $this->contactModel->email = $data['email'] ?? '';
            $this->contactModel->phone = $data['phone'];
            $this->contactModel->message = $data['message'] ?? '';
            
            if ($this->contactModel->create()) {
                $contact_id = $this->contactModel->id;
                
                // Send notification (optional)
                $this->sendContactNotification($contact_id);
                
                return [
                    'success' => true, 
                    'message' => 'Contact inquiry submitted successfully', 
                    'contact_id' => $contact_id
                ];
            } else {
                return ['success' => false, 'message' => 'Failed to submit contact inquiry'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error submitting contact inquiry: ' . $e->getMessage()];
        }
    }
    
    public function deleteContact($id) {
        try {
            $this->contactModel->id = $id;
            if ($this->contactModel->delete()) {
                return ['success' => true, 'message' => 'Contact inquiry deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'Failed to delete contact inquiry'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error deleting contact inquiry: ' . $e->getMessage()];
        }
    }
    
    public function getRecentContacts($limit = 10) {
        try {
            $stmt = $this->contactModel->read();
            $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Sort by created_at descending and limit results
            usort($contacts, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
            
            $recent_contacts = array_slice($contacts, 0, $limit);
            
            return ['success' => true, 'data' => $recent_contacts];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching recent contacts: ' . $e->getMessage()];
        }
    }
    
    public function searchContacts($search_term) {
        try {
            $stmt = $this->contactModel->read();
            $all_contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $filtered_contacts = array_filter($all_contacts, function($contact) use ($search_term) {
                $search_lower = strtolower($search_term);
                return (
                    strpos(strtolower($contact['name']), $search_lower) !== false ||
                    strpos(strtolower($contact['email']), $search_lower) !== false ||
                    strpos(strtolower($contact['phone']), $search_lower) !== false ||
                    strpos(strtolower($contact['message']), $search_lower) !== false
                );
            });
            
            return ['success' => true, 'data' => array_values($filtered_contacts)];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error searching contacts: ' . $e->getMessage()];
        }
    }
    
    public function getContactStatistics() {
        try {
            $stmt = $this->contactModel->read();
            $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $today = date('Y-m-d');
            $last_week = date('Y-m-d', strtotime('-7 days'));
            $last_month = date('Y-m-d', strtotime('-30 days'));
            
            $stats = [
                'total_contacts' => count($contacts),
                'today' => 0,
                'this_week' => 0,
                'this_month' => 0
            ];
            
            foreach ($contacts as $contact) {
                $contact_date = date('Y-m-d', strtotime($contact['created_at']));
                
                if ($contact_date === $today) {
                    $stats['today']++;
                }
                
                if ($contact_date >= $last_week) {
                    $stats['this_week']++;
                }
                
                if ($contact_date >= $last_month) {
                    $stats['this_month']++;
                }
            }
            
            return ['success' => true, 'data' => $stats];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error fetching contact statistics: ' . $e->getMessage()];
        }
    }
    
    private function sendContactNotification($contact_id) {
        // This would typically send an email notification
        // For now, we'll just log it
        error_log("New contact inquiry: #" . $contact_id);
        
        // Example email sending (uncomment and configure if needed)
        /*
        $to = "admin@artisanstationery.com";
        $subject = "New Contact Inquiry - #" . $contact_id;
        $message = "A new contact inquiry has been received. Contact ID: #" . $contact_id;
        mail($to, $subject, $message);
        */
    }
}
?>