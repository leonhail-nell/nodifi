import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Stack, Typography } from '@mui/material';
import { formatAbn, formatAcn, formatPhoneWithPattern } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { createActionDisplayColumn } from '../../common/NodifiTable/helpers/createActionDisplayColumn';

type OrphanEntityData = App.ApplicationForms.RoleTree.Data.Responses.OrphanEntityData;

interface OrphanEntitiesTableProps {
  orphans?: OrphanEntityData[];
  onDelete?: (row: OrphanEntityData) => void;
  isLoading?: boolean;
  isError?: boolean;
}

export const OrphanEntitiesTable = ({
  orphans = [],
  onDelete,
  isLoading = false,
  isError = false,
}: OrphanEntitiesTableProps) => {
  const columnHelper = createColumnHelper<OrphanEntityData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<OrphanEntityData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 200,
      }),
      columnHelper.accessor('entityType', {
        header: 'Type',
        size: 180,
        cell: (context) => {
          const entityType = context.getValue();
          return <Typography>{entityType?.name ?? 'Unknown'}</Typography>;
        },
      }),
      columnHelper.display({
        id: 'details',
        header: 'Details',
        minSize: 200,
        cell: ({ row }) => {
          const entity = row.original;
          if (entity.phone || entity.email) {
            return (
              <Stack>
                {entity.phone && <Typography>{formatPhoneWithPattern(entity.phone)}</Typography>}
                {entity.email && <Typography>{entity.email}</Typography>}
              </Stack>
            );
          }
          return (
            <Stack>
              {entity.abn && <Typography>ABN: {formatAbn(entity.abn)}</Typography>}
              {entity.acn && <Typography>ACN: {formatAcn(entity.acn)}</Typography>}
            </Stack>
          );
        },
      }),
      createActionDisplayColumn<OrphanEntityData>({
        icon: <DeleteOutlined color="error" />,
        onClick: (row) => onDelete?.(row),
      }),
    ],
    [columnHelper, onDelete]
  );

  return <NodifiTable data={orphans} columns={columns} isLoading={isLoading} isError={isError} />;
};
