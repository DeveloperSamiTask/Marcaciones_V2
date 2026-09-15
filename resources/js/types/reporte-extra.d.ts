export interface ReporteExtra{
    empleado: {
        id: number
        dni: string
        nombres: string
        apellidos: string
        area: {
            id: number
            nombre: string
        }
        jornada: {
            id: number,
            nombre: string,
        }
        horario?: {
            ingreso?: string,
            salida?: string,
            estado?: string,
            validado?: number,
        }
        marcacion?: {
            id?: number,
            ingreso?: string,
            salida?: string,
            ingreso_refri?: string,
            salida_refri?: string,
            total?: string,
            tardanza?: string,
            sustento?: string,
            estado?: number,
            estado_horas_extra: number,
        }
    }
    horas: number;
    extra: number;
    feriado?: string;
    feriado_minutos?: number;
    estado: string;
}

export interface FeriadoUsado {
    empleado_id: number;
    apellidos: string;
    nombres: string;
    dni: string;
    area: string;
    jornada: string;
    fecha_he: string;
    extra_restante: string;
    extra_consumido: string;
    destino_compensacion: string;
    fecha_uso: string;
    fecha_edicion?: string;
}