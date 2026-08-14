/*
SQLyog Community v8.82 
MySQL - 5.0.51b-community-nt : Database - pinpost
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`pinpost` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `pinpost`;

/*Table structure for table `DEPARTMENT` */

DROP TABLE IF EXISTS `DEPARTMENT`;

CREATE TABLE `DEPARTMENT` (
  `dept_id` integer(6) NOT NULL,
  `course` varchar(50) default NULL,
  PRIMARY KEY  (`dept_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `DEPARTMENT` */

insert into `DEPARTMENT`(`dept_id`,`course`) values (000001,'CICCT'),(000002,'COE'),(000003,'CAS');

/*Table structure for table `ADMIN` */

DROP TABLE IF EXISTS `ADMIN`;

CREATE TABLE `ADMIN` (
  `admin_id` int(6) NOT NULL auto_increment,
  `username` varchar(50) default NULL,
  `password` varchar(50) default NULL,
  `fname` varchar(50) default NULL,
  `lname` varchar(50) default NULL,
  `deptNAme` varchar(50) default NULL,
  `dept_id` integer NOT NULL,
  PRIMARY KEY  (`admin_id`),
  Foreign Key (`dept_id`) references DEPARTMENT(`dept_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `ADMIN` */

insert  into `ADMIN`(`admin_id`,`username`,`password`,`fname`,`lname`,`deptNAme`) values (1,'marychris','123','Mary Chris','Auza','ICCT'),(2,'sarena','123','Sarena Gay','Pasana','ICCT');

/*Table structure for table `POST` */

DROP TABLE IF EXISTS `POST`;

CREATE TABLE `POST` (
  `post_id` int(10) NOT NULL auto_increment,
  `title` varchar(50) default NULL,
  `post` varchar(2000) default NULL,
  `datePosted` varchar(50) default NULL,
  `postExpireDate` varchar(50) default NULL,
  `admin_id` integer(6) NOT NULL,
  PRIMARY KEY (`post_id`),
  Foreign Key (`admin_id`) references ADMIN(`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Table structure for table `USER` */

DROP TABLE IF EXISTS `USER`;

CREATE TABLE `USER` (
  `stud_id` varchar(15) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(50) default NULL,
  `fname` varchar(50) default NULL,
  `lname` varchar(50) default NULL,
  `course` varchar(50) default NULL,
  `dept_id` integer NOT NULL,
  PRIMARY KEY  (`stud_id`),
  Foreign Key (`dept_id`) references DEPARTMENT(`dept_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `USER` */

insert  into `USER`(`stud_id`,`username`,`password`,`fname`,`lname`,`course`) values (1,'marychris','123','Mary Chris','Auza','ICCT'),(2,'sarena','123','Sarena Gay','Pasana','ICCT');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
