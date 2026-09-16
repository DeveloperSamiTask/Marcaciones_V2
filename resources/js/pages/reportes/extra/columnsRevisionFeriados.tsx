'use client';

import { FeriadoUsado } from '@/types/reporte-extra';
import { ColumnDef } from '@tanstack/react-table';

const formatTime = (time?: string | null): string => {
    if (!time) return '—';
    const [hours = '00', minutes = '00'] = time.split(':');
    return `${hours}:${minutes}`;
};

export const columnsRevisionFeriados: ColumnDef<FeriadoUsado>[] = [
    { accessorKey: 'area', header: 'AREA' },
    { accessorKey: 'dni', header: 'DNI' },
    {
        accessorKey: 'apellidos',
        header: 'EMPLEADO',
        cell: ({ row }) => `${row.original.apellidos} ${row.original.nombres}`,
    },
    { accessorKey: 'jornada', header: 'JORNADA' },
    { accessorKey: 'fecha_he', header: 'ORIGEN FERIADO' },
    {
        accessorKey: 'extra_consumido',
        header: 'FERIADO CONSUMIDO',

        cell: ({ row }) => <span className="font-medium text-red-500">{formatTime(row.original.extra_consumido)}</span>,
    },
    {
        accessorKey: 'extra_restante',
        header: 'FERIADO RESTANTE',
        cell: ({ row }) => <span className="font-medium text-green-600">{formatTime(row.original.extra_restante)}</span>,
    },
    {
        accessorKey: 'destino_compensacion',
        header: 'DESTINO FERIADO',
        cell: ({ row }) => row.original.destino_compensacion ?? '—',
    },
    {
        accessorKey: 'fecha_uso',
        header: 'FECHA EDICION',
        cell: ({ row }) => row.original.fecha_edicion ?? '—',
    },
];
