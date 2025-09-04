<?php

class Article {

	private int $idArticle;
	private string $title;	
	private string $published_at;
    private string $picture;
    private string $content;
    private int $idUser;

    public function __construct(int $idArticle= 0, string $title ="", string $published_at = "", string $picture ="", string $content ="", int $idUser= 0)
	{
		$this->idArticle = $idArticle;
		$this->title = $title;
		$this->published_at = $published_at;
		$this->picture = $picture;
	}

	

	public function getIdArticle() : int {
		return $this->idArticle;
	}

	public function getTitle() : string {
		return $this->title;
	}

	public function getPublished_at() : string {
		return $this->published_at;
	}

	public function getPicture()  : string {
		return $this->picture;
	}

    public function getContent()  : string {
		return $this->content;
	}
	
    public function getIdUser()  : int {
		return $this->content;
	}
		

    public function setIdArticle(int $id) : void {
		$this->idArticle = $id;
		}

	public function setTitle(string $t) : void {
		$this->title = $t;
		}

        public function setPublished_at(string $p) : void {
		$this->published_at = $p;
		}

        public function setPicture(string $pic) : void {
		$this->picture = $pic;
		}

        public function setContent(string $c) : void {
		$this->content = $c;
		}

        public function setIdUser(string $idU) : void {
		$this->idUser = $idU;
		}
	

    public function __toString() : string {
        echo("id de l'article : " + $this->idArticle + "" + $this->title + "" + $this->published_at + "" +$this->picture + "" + $this->content + "" + $this->idUser );
    }

}