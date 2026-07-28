Drop database if exists pm_news;

create database pm_news;

use pm_news;

create table users
(
    id int not null auto_increment primary key,
    user_name varchar(50) not null,
    gender enum('Male','Female','Custom') not null,
    email varchar(120) not null unique,
    password varchar(120) not null,
    fb varchar(255) not null,
    instagram varchar(255) not null,
    twitter varchar(255) not null,
    date datetime not null default current_timestamp(),
    picture varchar(120) not null,
    verify varchar(50),
    status int default 0

);

create table categories
(
    id int not null auto_increment primary key,
    name varchar(50),
    status int default 1
);

create table posts
(
    id int not null auto_increment primary key,
    title varchar(300) not null,
    post varchar(12000) not null,
    date datetime not null default current_timestamp(),
    views int not null default 0,
    category_id int not null,
    user_id int not null,
    thumbnail varchar(120),
    status int default 0,
    foreign key(category_id) references categories(id),
    foreign key(user_id) references users(id)
);


insert into users(
    user_name,
    gender,
    email,
    password,
    fb,
    instagram,
    twitter,
    picture,
    verify)values(
        'Aimalyar',
        'Male',
        'aimal@gmail.com',
        'admin',
        '#',
        '#',
        '#',
        '1.jpg',
        'verified'
    ),(
        'Hamidullah',
        'Male',
        'hamidullah840@gmail.com',
        'admin',
        '#',
        '#',
        '#',
        '3.jpg',
        'verified'
    ),(

        'Afghan',
        'Male',
        'afghan@gmail.com',
        'admin',
        '#',
        '#',
        '#',
        '4.jpg',
        'verified'
    ),(
        'wali',
        'Male',
        'wali@gmail.com',
        'admin',
        '#',
        '#',
        '#',
        '2.jpg',
        'verified'
    );

    insert into categories(name)values('General'),('Political'),('Sports'),('Economics');

    insert into posts(
        title,
        post,
        category_id,
        user_id,
        thumbnail
    )values(
        'Title1',
        'Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You ca
        n also type a keyword to search online fo
        r the video that best fits your document.',
        1,
        1,
        '1.jpg'
    ),(
        'Title2',
        'Video provides a powerful way to help you prove your point. When you click Online Video, you can paste in the embed code for the video you want to add. You ca
        n also type a keyword to search online fo
        r the video that best fits your document.',
        2,
        1,
       '2.jpg'
    );