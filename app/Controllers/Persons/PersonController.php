<?php

namespace App\Controllers\Persons;

use App\Core\Controller;
use App\Models\Person;

class PersonController extends Controller
{
    public function index()
    {
        $personModel = new Person();
        $persons = $personModel->all(); // call as instance method, not static
        $this->view('person/index', compact('persons'));
    }
    public function getPersonsData()
    {
        $personModel = new Person();
        $persons = $personModel->all();

        header('Content-Type: application/json');
        echo json_encode($persons);
    }

    public function create()
    {
        $this->view('person/addNew');
    }

    public function store()
    {
        header('Content-Type: application/json');

        $response = ['success' => false, 'message' => '', 'data' => null];

        // Validate required fields
        if (empty($_POST['firstName']) || empty($_POST['lastName']) || empty($_POST['email'])) {
            $response['message'] = "First Name, Last Name, and Email are required.";
            echo json_encode($response);
            return;
        }

        try {
            $personModel = new Person();
            if ($personModel->emailExists($_POST['email'])) {
                $response['message'] = "Email already exists.";
                echo json_encode($response);
                return;
            }
            if (!empty($_POST['phone']) && $personModel->phoneExists($_POST['phone'])) {
                $response['message'] = "Phone number already exists.";
                echo json_encode($response);
                return;
            }

            $imageName = null;

            // IMAGE UPLOAD (optional)
            if (!empty($_FILES['image']['name'])) {

                // Change upload folder to public/assets
                $folder = __DIR__ . '/../../../public/assets/uploads/';

                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($_FILES['image']['type'], $allowed)) {
                    $response['message'] = "Invalid image type.";
                    echo json_encode($response);
                    return;
                }

                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $imageName = uniqid('img_', true) . '.' . $ext;
                $targetPath = $folder . $imageName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $response['message'] = "Failed to upload image.";
                    echo json_encode($response);
                    return;
                }
            }


            // Insert into database
            $id = $personModel->create([
                'firstName'  => htmlspecialchars($_POST['firstName']),
                'lastName'   => htmlspecialchars($_POST['lastName']),
                'email'      => htmlspecialchars($_POST['email']),
                'phone'      => $_POST['phone'] ?? null,
                'dob'        => $_POST['dob'] ?? null,
                'age'        => $_POST['age'] ?? null,
                'image'      => $imageName,
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s")
            ]);

            $response['success'] = true;
            $response['message'] = "Person created successfully.";
            $response['data'] = ['id' => $id];
        } catch (\Exception $e) {
            $response['message'] = "Error: " . $e->getMessage();
        }

        echo json_encode($response);
    }


    // Return single person by ID
    public function show()
    {
        $id = $_GET['id'] ?? null;
        $personModel = new Person();
        $person = $personModel->find($id);

        if ($person) {
            header('Content-Type: application/json');
            echo json_encode($person);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Person not found']);
        }
    }




    public function update()
    {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => '', 'data' => null];

        $id = $_POST['id'] ?? null;
        if (!$id) {
            $response['message'] = "Person ID is required.";
            echo json_encode($response);
            return;
        }

        try {
            $personModel = new Person();
            $person = $personModel->find($id);

            if (!$person) {
                $response['message'] = "Person not found.";
                echo json_encode($response);
                return;
            }

            // Validate required fields
            if (empty($_POST['firstName']) || empty($_POST['lastName']) || empty($_POST['email'])) {
                $response['message'] = "First Name, Last Name, and Email are required.";
                echo json_encode($response);
                return;
            }

            $imageName = $person['image']; // keep old image by default

            // IMAGE UPLOAD (optional)
            if (!empty($_FILES['image']['name'])) {
                $folder = __DIR__ . '/../../../public/assets/uploads/';

                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($_FILES['image']['type'], $allowed)) {
                    $response['message'] = "Invalid image type.";
                    echo json_encode($response);
                    return;
                }

                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $newImageName = uniqid('img_', true) . '.' . $ext;
                $targetPath = $folder . $newImageName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    // Remove old image if exists
                    if (!empty($person['image']) && file_exists($folder . $person['image'])) {
                        unlink($folder . $person['image']);
                    }
                    $imageName = $newImageName; // set new image
                } else {
                    $response['message'] = "Failed to upload new image. Keeping old image.";
                    echo json_encode($response);
                    return;
                }
            }

            // Update database
            $personModel->update($id, [
                'firstName' => htmlspecialchars($_POST['firstName']),
                'lastName'  => htmlspecialchars($_POST['lastName']),
                'email'     => htmlspecialchars($_POST['email']),
                'phone'     => $_POST['phone'] ?? null,
                'dob'       => $_POST['dob'] ?? null,
                'age'       => $_POST['age'] ?? null,
                'image'     => $imageName,
                'updated_at' => date("Y-m-d H:i:s")
            ]);

            $response['success'] = true;
            $response['message'] = "Person updated successfully.";
            $response['data'] = ['id' => $id, 'image' => $imageName];
        } catch (\Exception $e) {
            $response['message'] = "Error: " . $e->getMessage();
        }

        echo json_encode($response);
    }


    public function delete()
    {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => ''];

        $id = $_POST['id'] ?? null;
        if (!$id) {
            $response['message'] = "ID is required.";
            echo json_encode($response);
            return;
        }

        try {
            $personModel = new Person();
            $person = $personModel->find($id);

            if (!$person) {
                $response['message'] = "Person not found.";
                echo json_encode($response);
                return;
            }

            // Remove old image if exists
            if (!empty($person['image'])) {
                $imagePath = __DIR__ . '/../../../public/assets/uploads/' . $person['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            // Delete record from database
            if ($personModel->delete($id)) {
                $response['success'] = true;
                $response['message'] = "Person deleted successfully.";
            } else {
                $response['message'] = "Failed to delete person.";
            }
        } catch (\Exception $e) {
            $response['message'] = "Error: " . $e->getMessage();
        }

        echo json_encode($response);
    }
}