<?php

class User {

	private int $idUser;
	private string $name;	
	private string $mail;	
	private string $password;

    
    public function __construct(int $idUser= 0, string $name ="", string $mail = "", string $password ="")
	{
		$this->idUser = $idUser;
		$this->name = $name;
		$this->mail = $mail;
		$this->password = $password;
	}

	

	public function getIdUser() : int {
		return $this->idUser;
	}

	public function getName() : string {
		return $this->name;
	}

	public function getMail() : string {
		return $this->mail;
	}

	public function getPassword()  : string {
		return $this->password;
	}
		
    public function setIdUser(int $id) : void {
		$this->idUser = $id;
		}

	public function setName(string $n) : void {
		$this->name = $n;
		}

        public function setMail(string $m) : void {
		$this->mail = $m;
		}

        public function setPassword(string $p) : void {
		$this->password = $p;
		}
	

    public function __toString() : string {
        echo("id de l'user : " + $this->idUser + "Nom user : " + $this->name + "mail de l'user : " + $this->mail + "mot de passe de l'user : " +$this->password );
    }

}