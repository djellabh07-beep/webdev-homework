-- Hiba Djellab.
CREATE TABLE attendance (
  session_id INT NOT NULL,
  student_id INT NOT NULL,
  present TINYINT(1) NOT NULL DEFAULT 0,
  participated TINYINT(1) NOT NULL DEFAULT 0,
  UNIQUE KEY session_student (session_id, student_id)
);
