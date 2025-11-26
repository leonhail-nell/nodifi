import { Autocomplete, Divider, Stack, TextField, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo, useState } from 'react';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { RadioCheckField } from '../Forms/RadioCheckField.component';

type dataType = {
  name: string;
  leadsLastMonth: string;
  leadsThisMonth: string;
  lastLead: string;
};

export const DistributionSettingsContent = () => {
  const [value, setValue] = useState('Round Robin');
  const columnHelper = createColumnHelper<dataType>();

  const data = [
    {
      name: 'Fiona Ultimo',
      leadsLastMonth: '30',
      leadsThisMonth: '40',
      lastLead: '01/01/2025 at 10:31am',
    },
    {
      name: 'John Ultimo',
      leadsLastMonth: '30',
      leadsThisMonth: '40',
      lastLead: '01/01/2025 at 10:31am',
    },
  ];

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<dataType, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        id: 'name',
        header: 'Name',
        minSize: 200,
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('leadsLastMonth', {
        id: 'leadsLastMonth',
        header: 'Leads Last Month',
        size: 140,
        meta: {
          textOverflow: true,
          align: 'right',
        },
      }),
      columnHelper.accessor('leadsThisMonth', {
        id: 'leadsThisMonth',
        header: 'Leads This Month',
        size: 140,
        meta: {
          textOverflow: true,
          align: 'right',
        },
      }),
      columnHelper.accessor('lastLead', {
        id: 'lastLead',
        header: 'Last Lead',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={3}>
      <Stack spacing={2}>
        <Typography variant={'h6'}>Distribution Method</Typography>
        <Stack direction={'row'} spacing={2} alignContent={'center'} width={570}>
          <RadioCheckField
            checked={value === 'Round Robin'}
            onChange={() => setValue('Round Robin')}
            label={
              <Stack>
                <Typography variant={'body2'}>Round Robin</Typography>
                <Typography>Leads are evenly assigned to all active staff in the distribution pool.</Typography>
              </Stack>
            }
          />
          <RadioCheckField
            checked={value === 'Single User'}
            onChange={() => setValue('Single User')}
            label={
              <Stack>
                <Typography variant={'body2'}>Single User</Typography>
                <Typography>All leads are assigned to a single user.</Typography>
              </Stack>
            }
          />
        </Stack>
      </Stack>

      <Divider />

      {value === 'Round Robin' ? (
        <Stack spacing={1}>
          <Stack>
            <Typography variant={'h6'}>Distribution Pool</Typography>
            <Typography>
              Configure which staff should be assigned leads, the count of leads is for the past 21 days.
            </Typography>
          </Stack>
          <NodifiTable data={data ?? []} columns={columns} />;
        </Stack>
      ) : (
        <FieldWrapper
          fieldId={'assignTo'}
          label={'Assign To'}
          renderField={(error, id) => (
            <Autocomplete
              id={id}
              noOptionsText={'No assignees found'}
              getOptionLabel={(option) => option || ''}
              value={'John Ultimo (Me)'}
              options={['John Ultimo (Me)', 'Jane Doe', 'Alice Smith']}
              renderInput={(params) => <TextField error={error} {...params} />}
            />
          )}
        />
      )}
    </Stack>
  );
};
