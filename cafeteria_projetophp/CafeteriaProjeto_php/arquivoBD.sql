create database CafeteriaK;

use CafeteriaK;

create table cliente(
	codigo int not null auto_increment primary key,
    nome varchar(200) not null,
    telefone varchar(200) not null,
    email varchar(200) not null,
    CPF bigint not null
)engine = InnoDB;
select * from cliente;