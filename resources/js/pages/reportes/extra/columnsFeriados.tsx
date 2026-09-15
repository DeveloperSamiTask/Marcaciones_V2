'use client';

import { Button } from '@/components/ui/button';
import { ColumnDef } from '@tanstack/react-table';
import { ArrowUpDown } from 'lucide-react';
import { ReporteExtra } from '@/types/reporte-extra';

const formatMinutes = (minutes?: number): string => {
    if (typeof minutes !== 'number') return '-';

    const hours = Math.floor(minutes / 60);
    const remainingMinutes = minutes % 60;

    return `${String(hours).padStart(2, '0')}:${String(remainingMinutes).padStart(2, '0')}`;
};

export const columnsFeriados: ColumnDef<ReporteExtra>[] = [
    {
        accessorKey: 'empleado.area.nombre',
        header: ({ column }) => (
            <Button variant="ghost" onClick={() => column.toggleSorting(column.getIsSorted() === 'asc')}>
                AREA
                <ArrowUpDown className="ml-2 h-4 w-4" />
            </Button>
        ),
        cell: ({ row }) => row.original.empleado.area.nombre,
    },
    {
        accessorKey: 'empleado.dni',
        header: 'DNI',
        cell: ({ row }) => <span className="text-blue-500">{row.original.empleado.dni}</span>,
    },
    {
        accessorKey: 'empleado.apellidos',
        header: ({ column }) => (
            <Button variant="ghost" onClick={() => column.toggleSorting(column.getIsSorted() === 'asc')}>
                ENCARGADO
                <ArrowUpDown className="ml-2 h-4 w-4" />
            </Button>
        ),
        cell: ({ row }) => `${row.original.empleado.apellidos} ${row.original.empleado.nombres}`,
    },
    {
        accessorKey: 'empleado.jornada.nombre',
        header: ({ column }) => (
            <Button variant="ghost" onClick={() => column.toggleSorting(column.getIsSorted() === 'asc')}>
                JORNADA
                <ArrowUpDown className="ml-2 h-4 w-4" />
            </Button>
        ),
        cell: ({ row }) => row.original.empleado.jornada.nombre,
    },
    {
        accessorKey: 'feriado_minutos',
        header: 'FERIADO DISPONIBLE',
        cell: ({ row }) => (
            <span className="font-medium text-green-600">
                {formatMinutes(row.original.feriado_minutos)}
            </span>
        ),
    },
];