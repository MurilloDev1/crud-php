/*
create database crud_php;
use crud_php;

    database.sql -> test

*/
create table users (
    id              int auto_increment primary key,
    name            varchar(60),
    email           varchar(90),
    birthdate       date,
    password        varchar(255),
    phone_number    varchar(20),
    photo           varchar(120)
);

insert into users (name, email, birthdate, password, phone_number, photo) values 
("Teste da silva 1","teste@gmail.com",'2000-01-01',"senha123","12345678900","./uploads/foto.jpeg"),
("Teste da silva 2","teste2@gmail.com",'2000-01-02',"senha123","12345678902","./uploads/foto2.jpeg");