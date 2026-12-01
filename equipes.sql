USE ea_employes;

CREATE TABLE equipe(
    numEqui int(5) PRIMARY KEY AUTO_INCREMENT NOT NULL,
    code char(5) NOT NULL,
    libelle char(20) NOT NULL,
    secteur char(5) NOT NULL
);

INSERT INTO equipe (code, libelle, secteur) VALUES ('DIR01', 'Direction Generale', 'ADMIN');
INSERT INTO equipe (code, libelle, secteur) VALUES ('NUI01', 'Equipe de Nuit', 'PROD');
INSERT INTO equipe (code, libelle, secteur) VALUES ('JOU01', 'Equipe de Jour', 'PROD');
INSERT INTO equipe (code, libelle, secteur) VALUES ('MAT01', 'Equipe du Matin', 'PROD');
INSERT INTO equipe (code, libelle, secteur) VALUES ('LOG01', 'Logistique Stock', 'LOGIS');
INSERT INTO equipe (code, libelle, secteur) VALUES ('MNT01', 'Maintenance Tech', 'TECH');
INSERT INTO equipe (code, libelle, secteur) VALUES ('RH001', 'Ressources Humaines', 'ADMIN');
INSERT INTO equipe (code, libelle, secteur) VALUES ('COM01', 'Service Commercial', 'VENTE');
INSERT INTO equipe (code, libelle, secteur) VALUES ('INF01', 'Support Informatique', 'IT');
INSERT INTO equipe (code, libelle, secteur) VALUES ('QUA01', 'Controle Qualite', 'QUAL');

