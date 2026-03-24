import { Header } from '@tanstack/react-table';

// Minimum rendered width for cells with standard padding (16px left + 16px right)
const CELL_HORIZONTAL_PADDING = 32;

function getSize(size = 10, max = Number.MAX_SAFE_INTEGER, min = 10) {
  return Math.max(Math.min(size, max), min);
}

/**
 * Calculates the sizing of table columns and distributes available width proportionally.
 * This function acts as an extension for TanStack Table, ensuring proper column sizing
 * based on provided metadata, including `isGrow`, `widthPercentage`, and size constraints.
 *
 * @template DataType - The generic type of data used in the table rows.
 *
 * @param {Header<DataType, unknown>[]} columns - An array of column headers. Each header contains
 *   metadata about the column, including size, constraints, and growth behavior.
 * @param {number} totalWidth - The total width available for the table, including padding and margins.
 * @param {number} reservedWidth - Space set aside for actions not explicitly defined in the ColumnDefs.
 *   For example space for buttons to toggle row expansion.
 * @returns {Record<string, number>} An object mapping column IDs to their calculated sizes.
 */
export const calculateTableSizing = <DataType>(
  columns: Header<DataType, unknown>[],
  totalWidth: number,
  reservedWidth: number = 0
): Record<string, number> => {
  let totalAvailableWidth = totalWidth - reservedWidth;
  let totalIsGrow = 0;

  columns.forEach((header) => {
    const column = header.column.columnDef;

    if (column?.meta?.widthPercentage) {
      if (!column.meta?.isGrow) {
        let calculatedSize = 100;
        if (column?.meta?.widthPercentage) {
          calculatedSize = column.meta.widthPercentage * totalWidth * 0.01;
        } else {
          calculatedSize = totalWidth / columns.length;
        }

        const size = getSize(calculatedSize, column.maxSize, column.minSize);

        column.size = size;
      }
    }

    if (column.meta?.isGrow) {
      totalIsGrow += 1;
    } else {
      const size = getSize(column.size, column.maxSize, column.minSize);
      const effectiveSize = column.meta?.noPadding ? size : Math.max(size, CELL_HORIZONTAL_PADDING);
      totalAvailableWidth -= effectiveSize;
    }
  });

  const sizing: Record<string, number> = {};

  columns.forEach((header) => {
    const column = header.column.columnDef;
    if (column.meta?.isGrow) {
      const calculatedSize = Math.floor(totalAvailableWidth / totalIsGrow);
      const size = getSize(calculatedSize, column.maxSize, column.minSize);

      column.size = size;
      sizing[`${header.column.id}`] = size;
    } else {
      const size = Number(column.size);
      sizing[`${header.column.id}`] = column.meta?.noPadding ? size : Math.max(size, CELL_HORIZONTAL_PADDING);
    }
  });

  return sizing;
};
