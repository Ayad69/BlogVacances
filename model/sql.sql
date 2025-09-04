

CREATE TABLE USERS (

idUser int AUTO_INCREMENT,
name varchar (50) not null,
mail varchar (50) not null,
password varchar(50) not null,
CONSTRAINT idUser_PK PRIMARY KEY (idUser)

)
ENGINE=INNODB;


CREATE TABLE ARTICLES (

idArticle int AUTO_INCREMENT,
title varchar (255) not null,
published_at datetime not null,
picture varchar (255),
content text not null,
idUser int,

CONSTRAINT idArticle_PK PRIMARY KEY (idArticle),
CONSTRAINT idUser_FK FOREIGN KEY (idUser) REFERENCES USERS (idUser) 

)
ENGINE=INNODB;

drop table ARTICLES;
drop table USERS;