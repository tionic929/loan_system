<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Users Controller
 *
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->Customers = $this->fetchTable('Customers');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $users = $this->paginate($this->Users);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => [],
        ]);
        $customer = $this->Customers->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('user', 'customer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $roles = [
            'superadmin' => 'Super Admin',	
            'branch_admin' => 'Branch Admin',
            'loan_approver' => 'Loan Approver',
            'customer' => 'Customer',
        ];
        $this->set(compact('user', 'roles'));
    }

    public function addCustomer()
    {
        $user = $this->Users->newEmptyEntity();
        $customer = $this->Customers->newEmptyEntity();
    
        if ($this->request->is('post')) {
            $data = $this->request->getData();
    
            $userData = [
                'username' => $data['username'],
                'password' => $data['password'],
                'email' => $data['email'],
                'role' => 'customer',
            ];
    
            $user = $this->Users->patchEntity($user, $userData);
    
            if ($this->Users->save($user)) {
                $customerData = [
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'account_number' => $data['account_number'],
                ];
    
                $customer = $this->Customers->patchEntity($customer, $customerData);
    
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('Customer added successfully.'));
                    return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error(__('Customer could not be saved.'));
                }
            } else {
                $this->Flash->error(__('User could not be saved.'));
            }
        }   
        $this->set(compact('user', 'customer'));
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
    }

    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();
        
        if ($this->request->is('post', 'get')) {
            if ($result && $result->isValid()) {
                $user = $this->Authentication->getIdentity();
                $role = $user->get('role');
                
                switch ($role) {
                    case 'superadmin':
                        return $this->redirect(['controller' => 'Users', 'action' => 'index']);
                    case 'branch_admin':
                        return $this->redirect(['controller' => 'Branches', 'action' => 'index']);
                    case 'loan_approver':
                        return $this->redirect(['prefix' => 'Approver','controller' => 'Dashboard', 'action' => 'index']);
                    case 'customer':
                        return $this->redirect(['prefix' => 'Customer', 'controller' => 'Dashboard', 'action' => 'index']);
                    default:
                        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
                }
            } else {
                // Debug the authentication result
                debug($result);
                $this->Flash->error(__('Invalid username or password, try again'));
            }
        }
    }

    public function logout(){
        parent::logout();
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
