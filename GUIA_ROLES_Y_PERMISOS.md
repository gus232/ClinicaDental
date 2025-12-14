# 🔐 GUÍA COMPLETA DE ROLES Y PERMISOS - HMS

## 📊 RESUMEN DE ROLES

El sistema tiene **7 ROLES** con **58 PERMISOS** distribuidos en **9 categorías**.

---

## 👥 1. SUPER ADMIN (Prioridad: 1)

### 🎯 Descripción
Acceso **TOTAL** al sistema. Control completo sin restricciones.

### ✅ Permisos: **58/58 (100%)**

#### 👥 USUARIOS (8 permisos)
- ✅ `view_users` - Ver lista de usuarios
- ✅ `create_user` - Crear nuevos usuarios
- ✅ `edit_user` - Editar usuarios existentes
- ✅ `delete_user` - Eliminar usuarios
- ✅ `manage_roles` - Gestionar roles del sistema
- ✅ `assign_roles` - Asignar roles a usuarios
- ✅ `view_user_activity` - Ver actividad de usuarios
- ✅ `export_user_data` - Exportar datos de usuarios

#### 🏥 PACIENTES (7 permisos)
- ✅ `view_patients` - Ver lista de pacientes
- ✅ `create_patient` - Registrar nuevos pacientes
- ✅ `edit_patient` - Editar datos de pacientes
- ✅ `delete_patient` - Eliminar pacientes
- ✅ `view_own_patient_data` - Ver propios datos (como paciente)
- ✅ `export_patient_data` - Exportar datos de pacientes

#### 👨‍⚕️ DOCTORES (6 permisos)
- ✅ `view_doctors` - Ver lista de doctores
- ✅ `create_doctor` - Registrar nuevos doctores
- ✅ `edit_doctor` - Editar datos de doctores
- ✅ `delete_doctor` - Eliminar doctores
- ✅ `manage_specializations` - Gestionar especializaciones
- ✅ `view_doctor_schedule` - Ver horarios de doctores

#### 📅 CITAS (7 permisos)
- ✅ `view_appointments` - Ver todas las citas
- ✅ `create_appointment` - Crear nuevas citas
- ✅ `edit_appointment` - Modificar citas
- ✅ `cancel_appointment` - Cancelar citas
- ✅ `approve_appointment` - Aprobar citas pendientes
- ✅ `view_own_appointments` - Ver propias citas
- ✅ `export_appointment_data` - Exportar datos de citas

#### 📋 HISTORIALES MÉDICOS (7 permisos)
- ✅ `view_medical_records` - Ver historiales médicos
- ✅ `create_medical_record` - Crear registros médicos
- ✅ `edit_medical_record` - Editar historiales
- ✅ `delete_medical_record` - Eliminar registros
- ✅ `view_own_medical_records` - Ver propio historial
- ✅ `prescribe_medication` - Prescribir medicamentos
- ✅ `view_prescriptions` - Ver recetas médicas

#### 💰 FACTURACIÓN (7 permisos)
- ✅ `view_billing` - Ver facturación
- ✅ `create_invoice` - Crear facturas
- ✅ `edit_invoice` - Editar facturas
- ✅ `delete_invoice` - Eliminar facturas
- ✅ `process_payment` - Procesar pagos
- ✅ `generate_bill_report` - Generar reportes de facturación
- ✅ `apply_discounts` - Aplicar descuentos

#### 📊 REPORTES (5 permisos)
- ✅ `view_reports` - Ver reportes del sistema
- ✅ `generate_reports` - Generar nuevos reportes
- ✅ `export_reports` - Exportar reportes
- ✅ `view_statistics` - Ver estadísticas del sistema
- ✅ `view_analytics` - Ver análisis avanzados

#### ⚙️ SISTEMA (7 permisos)
- ✅ `manage_system_settings` - Configurar el sistema
- ✅ `manage_database` - Gestionar base de datos
- ✅ `view_system_logs` - Ver logs del sistema
- ✅ `backup_restore` - Backup y restauración
- ✅ `manage_modules` - Gestionar módulos
- ✅ `manage_notifications` - Configurar notificaciones
- ✅ `manage_templates` - Gestionar plantillas

#### 🔒 SEGURIDAD (4 permisos)
- ✅ `view_security_logs` - Ver logs de seguridad
- ✅ `manage_security_policies` - Gestionar políticas
- ✅ `unlock_accounts` - Desbloquear cuentas
- ✅ `force_password_reset` - Forzar cambio de contraseña

### 🎭 QUÉ PUEDE HACER:
- ✅ TODO - Sin ninguna restricción
- ✅ Crear, editar y eliminar usuarios, doctores, pacientes
- ✅ Gestionar todos los roles y permisos
- ✅ Acceder a todas las configuraciones del sistema
- ✅ Ver todos los logs y auditoría
- ✅ Hacer backup y restauración
- ✅ Desbloquear cuentas y resetear contraseñas

### 📱 ACCESO A VISTAS:
- `admin/dashboard.php` - Dashboard principal
- `admin/*` - TODAS las vistas de admin
- `doctor/*` - Todas las vistas de doctor
- `patient/*` - Todas las vistas de paciente

### 🔑 CREDENCIALES DE PRUEBA:
```
Email: admin@test.com
Contraseña: admin
```

---

## 👨‍💼 2. ADMIN (Prioridad: 10)

### 🎯 Descripción
Gestión general del sistema. Similar a Super Admin pero **SIN acceso a configuraciones críticas**.

### ✅ Permisos: **45/58 (78%)**

#### ✅ TIENE TODOS LOS PERMISOS EXCEPTO:
- ❌ `manage_system_settings` - NO puede cambiar config del sistema
- ❌ `manage_database` - NO puede gestionar BD directamente
- ❌ `backup_restore` - NO puede hacer backups
- ❌ `manage_modules` - NO puede activar/desactivar módulos
- ❌ `manage_security_policies` - NO puede cambiar políticas de seguridad
- ❌ Algunos permisos críticos de sistema

### 🎭 QUÉ PUEDE HACER:
- ✅ Gestionar usuarios (crear, editar, eliminar)
- ✅ Gestionar pacientes y doctores
- ✅ Ver y gestionar citas
- ✅ Ver historiales médicos
- ✅ Gestionar facturación
- ✅ Generar reportes
- ✅ Ver logs de seguridad
- ✅ Desbloquear cuentas de usuarios
- ❌ NO puede cambiar configuraciones críticas del sistema

### 📱 ACCESO A VISTAS:
- `admin/dashboard.php`
- `admin/manage-users.php`
- `admin/manage-doctors.php`
- `admin/manage-patients.php`
- `admin/appointment-history.php`
- `admin/*` - Mayoría de vistas admin (excepto security-settings crítico)

### 🔑 CREDENCIALES DE PRUEBA:
```
Email: admin@clinica.com
Contraseña: admin123
```

---

## 👨‍⚕️ 3. DOCTOR (Prioridad: 20)

### 🎯 Descripción
Gestión de **pacientes y citas**. Puede ver y actualizar historiales médicos.

### ✅ Permisos: **25/58 (43%)**

#### 👥 USUARIOS (0 permisos)
- ❌ No puede gestionar usuarios

#### 🏥 PACIENTES (4 permisos)
- ✅ `view_patients` - Ver lista de pacientes
- ✅ `create_patient` - Registrar nuevos pacientes
- ✅ `edit_patient` - Editar datos de pacientes
- ❌ `delete_patient` - NO puede eliminar

#### 👨‍⚕️ DOCTORES (2 permisos)
- ✅ `view_doctors` - Ver lista de doctores
- ✅ `view_doctor_schedule` - Ver horarios

#### 📅 CITAS (5 permisos)
- ✅ `view_appointments` - Ver citas
- ✅ `create_appointment` - Crear citas
- ✅ `edit_appointment` - Modificar citas
- ✅ `cancel_appointment` - Cancelar citas
- ✅ `view_own_appointments` - Ver propias citas

#### 📋 HISTORIALES MÉDICOS (7 permisos)
- ✅ `view_medical_records` - Ver historiales
- ✅ `create_medical_record` - Crear registros
- ✅ `edit_medical_record` - Editar historiales
- ✅ `delete_medical_record` - Eliminar registros
- ✅ `view_own_medical_records` - Ver propio historial
- ✅ `prescribe_medication` - **PRESCRIBIR MEDICAMENTOS**
- ✅ `view_prescriptions` - Ver recetas

#### 💰 FACTURACIÓN (2 permisos)
- ✅ `view_billing` - Ver facturación
- ❌ NO puede crear/editar facturas

#### 📊 REPORTES (3 permisos)
- ✅ `view_reports` - Ver reportes
- ✅ `view_statistics` - Ver estadísticas
- ❌ NO puede generar reportes personalizados

#### ⚙️ SISTEMA (0 permisos)
- ❌ No tiene acceso a configuraciones

#### 🔒 SEGURIDAD (2 permisos)
- ✅ `view_security_logs` - Ver logs (solo propios)

### 🎭 QUÉ PUEDE HACER:
- ✅ Ver y gestionar **sus pacientes asignados**
- ✅ Crear y modificar **citas médicas**
- ✅ Ver, crear y editar **historiales médicos**
- ✅ **PRESCRIBIR MEDICAMENTOS** (recetas)
- ✅ Ver facturación de pacientes
- ✅ Buscar pacientes por nombre/ID
- ✅ Actualizar su propio perfil
- ❌ NO puede eliminar pacientes
- ❌ NO puede gestionar otros usuarios
- ❌ NO puede acceder a configuraciones del sistema

### 📱 ACCESO A VISTAS:
- `doctor/dashboard.php` - Dashboard del doctor
- `doctor/appointment-history.php` - Historial de citas
- `doctor/manage-patient.php` - Gestión de pacientes
- `doctor/search.php` - Buscar paciente
- `doctor/add-patient-detail.php` - Añadir detalles médicos
- `doctor/manage-medical-history.php` - Gestionar historial médico
- `doctor/edit-profile.php` - Editar perfil
- `doctor/change-password.php` - Cambiar contraseña

### 🔑 CREDENCIALES DE PRUEBA:
```
Email: doctor@test.com
Contraseña: doctor

Email: drmendez@test.com
Contraseña: doctor123
```

---

## 👩‍⚕️ 4. NURSE (Enfermera) (Prioridad: 25)

### 🎯 Descripción
Asistencia médica. Puede ver pacientes y citas, actualizar registros médicos básicos.

### ✅ Permisos: **15/58 (26%)**

#### 🏥 PACIENTES (3 permisos)
- ✅ `view_patients` - Ver pacientes
- ✅ `edit_patient` - Editar datos básicos
- ❌ NO puede crear ni eliminar

#### 📅 CITAS (4 permisos)
- ✅ `view_appointments` - Ver citas
- ✅ `create_appointment` - Crear citas
- ✅ `edit_appointment` - Modificar citas
- ❌ NO puede cancelar

#### 📋 HISTORIALES MÉDICOS (5 permisos)
- ✅ `view_medical_records` - Ver historiales
- ✅ `create_medical_record` - Crear registros básicos
- ✅ `edit_medical_record` - Editar registros
- ❌ `prescribe_medication` - **NO puede prescribir**
- ✅ `view_prescriptions` - Ver recetas

#### 💰 FACTURACIÓN (1 permiso)
- ✅ `view_billing` - Ver facturación

#### 📊 REPORTES (2 permisos)
- ✅ `view_reports` - Ver reportes
- ✅ `view_statistics` - Ver estadísticas

### 🎭 QUÉ PUEDE HACER:
- ✅ Ver información de pacientes
- ✅ Registrar signos vitales y observaciones
- ✅ Ver y crear citas
- ✅ Ver historiales médicos
- ✅ Ver recetas médicas
- ❌ NO puede prescribir medicamentos
- ❌ NO puede eliminar registros

### 📱 ACCESO A VISTAS:
- Dashboard de enfermera
- Ver pacientes
- Ver citas
- Actualizar registros médicos básicos

---

## 👤 5. RECEPTIONIST (Recepcionista) (Prioridad: 30)

### 🎯 Descripción
**Citas y registro de pacientes**. Primera línea de atención.

### ✅ Permisos: **12/58 (21%)**

#### 🏥 PACIENTES (3 permisos)
- ✅ `view_patients` - Ver pacientes
- ✅ `create_patient` - **REGISTRAR NUEVOS PACIENTES**
- ✅ `edit_patient` - Editar datos básicos

#### 👨‍⚕️ DOCTORES (2 permisos)
- ✅ `view_doctors` - Ver doctores
- ✅ `view_doctor_schedule` - **VER HORARIOS**

#### 📅 CITAS (5 permisos)
- ✅ `view_appointments` - Ver citas
- ✅ `create_appointment` - **CREAR CITAS**
- ✅ `edit_appointment` - Modificar citas
- ✅ `cancel_appointment` - **CANCELAR CITAS**
- ✅ `export_appointment_data` - Exportar citas

#### 💰 FACTURACIÓN (1 permiso)
- ✅ `view_billing` - Ver facturación básica

#### 📊 REPORTES (1 permiso)
- ✅ `view_statistics` - Ver estadísticas básicas

### 🎭 QUÉ PUEDE HACER:
- ✅ **REGISTRAR NUEVOS PACIENTES**
- ✅ **CREAR, MODIFICAR Y CANCELAR CITAS**
- ✅ Ver horarios de doctores disponibles
- ✅ Actualizar información de contacto de pacientes
- ✅ Ver facturación (solo consulta)
- ❌ NO puede ver historiales médicos
- ❌ NO puede gestionar doctores
- ❌ NO puede crear facturas

### 📱 ACCESO A VISTAS:
- Dashboard de recepción
- `manage-patients.php` - Registrar pacientes
- `manage-appointments.php` - Gestionar citas
- `view-doctors.php` - Ver doctores y horarios

---

## 🔬 6. LAB TECHNICIAN (Técnico de Laboratorio) (Prioridad: 35)

### 🎯 Descripción
**Resultados de laboratorio**. Registra y actualiza resultados de exámenes.

### ✅ Permisos: **8/58 (14%)**

#### 🏥 PACIENTES (1 permiso)
- ✅ `view_patients` - Ver pacientes

#### 📋 HISTORIALES MÉDICOS (4 permisos)
- ✅ `view_medical_records` - Ver historiales
- ✅ `create_medical_record` - **REGISTRAR RESULTADOS**
- ✅ `edit_medical_record` - Actualizar resultados
- ❌ NO puede eliminar

#### 📊 REPORTES (3 permisos)
- ✅ `view_reports` - Ver reportes de laboratorio
- ✅ `generate_reports` - **GENERAR REPORTES DE EXÁMENES**
- ✅ `export_reports` - Exportar resultados

### 🎭 QUÉ PUEDE HACER:
- ✅ Ver información de pacientes (solo para exámenes)
- ✅ **REGISTRAR RESULTADOS DE LABORATORIO**
- ✅ Actualizar resultados de exámenes
- ✅ Generar reportes de laboratorio
- ✅ Exportar resultados
- ❌ NO puede ver historial médico completo
- ❌ NO puede gestionar citas
- ❌ NO puede prescribir

### 📱 ACCESO A VISTAS:
- Dashboard de laboratorio
- Registrar resultados de exámenes
- Ver y editar resultados pendientes
- Generar reportes de laboratorio

---

## 👥 7. PATIENT (Paciente) (Prioridad: 40)

### 🎯 Descripción
Acceso **limitado a sus propios datos**. El rol más restrictivo.

### ✅ Permisos: **5/58 (9%)**

#### 🏥 PACIENTES (1 permiso)
- ✅ `view_own_patient_data` - **VER SOLO MIS DATOS**

#### 👨‍⚕️ DOCTORES (1 permiso)
- ✅ `view_doctors` - Ver lista de doctores

#### 📅 CITAS (1 permiso)
- ✅ `view_own_appointments` - **VER SOLO MIS CITAS**
- ✅ `create_appointment` - **AGENDAR CITAS**

#### 📋 HISTORIALES MÉDICOS (1 permiso)
- ✅ `view_own_medical_records` - **VER SOLO MI HISTORIAL**

#### 💰 FACTURACIÓN (1 permiso)
- ❌ NO puede ver facturación completa

### 🎭 QUÉ PUEDE HACER:
- ✅ Ver **SOLO sus propios datos personales**
- ✅ **AGENDAR CITAS** con doctores
- ✅ Ver **SOLO sus propias citas**
- ✅ Ver **SOLO su propio historial médico**
- ✅ Ver lista de doctores disponibles
- ✅ Actualizar su perfil personal
- ✅ Cambiar su contraseña
- ❌ NO puede ver datos de otros pacientes
- ❌ NO puede ver facturación
- ❌ NO puede cancelar citas (debe llamar)
- ❌ NO puede acceder a configuraciones

### 📱 ACCESO A VISTAS:
- `dashboard.php` - Dashboard del paciente
- `book-appointment.php` - **AGENDAR CITA**
- `appointment-history.php` - Ver mis citas
- `view-medical-history.php` - Ver mi historial médico
- `edit-profile.php` - Editar mi perfil
- `change-password.php` - Cambiar contraseña

### 🔑 CREDENCIALES DE PRUEBA:
```
Email: patient@test.com
Contraseña: patient

Email: jperez@test.com
Contraseña: patient123
```

---

## 📊 COMPARATIVA RÁPIDA

| Rol | Usuarios | Pacientes | Doctores | Citas | Historiales | Facturación | Reportes | Sistema | Seguridad |
|-----|----------|-----------|----------|-------|-------------|-------------|----------|---------|-----------|
| **Super Admin** | 8/8 | 7/7 | 6/6 | 7/7 | 7/7 | 7/7 | 5/5 | 7/7 | 4/4 |
| **Admin** | 7/8 | 7/7 | 6/6 | 7/7 | 6/7 | 7/7 | 5/5 | 2/7 | 3/4 |
| **Doctor** | 0/8 | 4/7 | 2/6 | 5/7 | 7/7 | 2/7 | 3/5 | 0/7 | 2/4 |
| **Nurse** | 0/8 | 3/7 | 1/6 | 4/7 | 5/7 | 1/7 | 2/5 | 0/7 | 0/4 |
| **Receptionist** | 0/8 | 3/7 | 2/6 | 5/7 | 0/7 | 1/7 | 1/5 | 0/7 | 0/4 |
| **Lab Technician** | 0/8 | 1/7 | 0/6 | 0/7 | 4/7 | 0/7 | 3/5 | 0/7 | 0/4 |
| **Patient** | 0/8 | 1/7 | 1/6 | 2/7 | 1/7 | 0/7 | 0/5 | 0/7 | 0/4 |

---

## 🎯 RECOMENDACIONES DE ASIGNACIÓN

### Para Personal Administrativo:
- **Gerente/Director:** Super Admin
- **Administrador General:** Admin
- **Recepcionista:** Receptionist

### Para Personal Médico:
- **Médicos:** Doctor
- **Enfermeras:** Nurse
- **Técnicos de Laboratorio:** Lab Technician

### Para Usuarios Externos:
- **Pacientes:** Patient

---

## 🔧 CÓMO ASIGNAR ROLES

### Desde el Panel Admin:
1. Ve a: `admin/manage-users.php`
2. Busca el usuario
3. Click en "Editar"
4. En la sección "Roles", marca los roles deseados
5. Guarda los cambios

### Un usuario puede tener MÚLTIPLES ROLES:
Por ejemplo: Un doctor que también es admin puede tener ambos roles.

---

## 📚 DOCUMENTACIÓN ADICIONAL

- **Guía Completa RBAC:** `docs/RBAC_USAGE_GUIDE.md`
- **Análisis Académico:** `docs/ANALISIS_PROYECTO_SIS321.md`
- **Gestión de Roles:** `docs/academic/GUIA_INFORME_8_2_ROLES.md`

---

**Fecha:** 13 de diciembre de 2025  
**Sistema:** HMS v2.5.0  
**Roles:** 7  
**Permisos:** 58  
**Categorías:** 9
