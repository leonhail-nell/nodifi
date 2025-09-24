import Add from '@mui/icons-material/Add';
import {
  Autocomplete,
  Box,
  Button,
  Divider,
  ListSubheader,
  Stack,
  Table,
  TableBody,
  TableCell,
  TextField,
  Typography,
} from '@mui/material';
import { t } from '@nodifi/i18n';
import { BankStatementsEnumsRequestType, BankStatementsEnumsStatementPeriod } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Control, Controller, useFieldArray, useForm, useWatch } from 'react-hook-form';
import { BankStatementPeriodOptions, defaultBankStatementRowRequest } from '../../../constants';
import {
  BankStatementRequestRowSchemaType,
  BankStatementSubjectSchemaType,
  ClientPortalConfigurationSchemaType,
} from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { BankStatementRow } from './BankStatementRow.component';

interface BankStatementRequestFormProps {
  control: Control<ClientPortalConfigurationSchemaType>;
  entities?: App.BankStatements.Data.SubjectData[];
  recipient: App.ClientPortal.Data.Responses.ClientPortalPeopleData | null;
}

export const BankStatementRequestForm = ({ control, entities, recipient }: BankStatementRequestFormProps) => {
  const { fields, append, remove, update } = useFieldArray({
    control,
    name: 'bankStatementRequests',
    keyName: '_id',
  });

  const {
    control: newRowControl,
    handleSubmit,
    reset,
  } = useForm<BankStatementRequestRowSchemaType>({
    mode: 'onChange',
    defaultValues: {
      subjects: [],
      statementPeriod: BankStatementsEnumsStatementPeriod.NinetyDays,
      updateRevokeStatus: false,
    },
  });

  const subjects = useWatch({
    control: newRowControl,
    name: 'subjects',
  });

  const isBankStatementSubjectAvailable = useCallback(
    ({
      selectedOption,
      existingOptions,
    }: {
      selectedOption: BankStatementSubjectSchemaType;
      existingOptions: BankStatementSubjectSchemaType[];
    }) =>
      (existingOptions.map((v) => v.type).includes(BankStatementsEnumsRequestType.Individual) &&
        selectedOption.type === BankStatementsEnumsRequestType.BusinessEntity) ||
      (existingOptions.map((v) => v.type).includes(BankStatementsEnumsRequestType.BusinessEntity) &&
        existingOptions.length >= 1) ||
      (existingOptions.map((v) => v.type).includes(BankStatementsEnumsRequestType.Individual) &&
        existingOptions.length >= 2),
    []
  );

  const disableSubmit = useMemo(() => subjects.length === 0, [subjects]);

  const handleAddBankStatementRequest = () => {
    handleSubmit((data) => {
      append({ ...defaultBankStatementRowRequest, ...data });
      reset();
    })();
  };

  const handleRemoveBankStatementField = useCallback(
    (index: number, field: BankStatementRequestRowSchemaType) => {
      if (field.id === '') {
        remove(index);
        return;
      }

      update(index, { ...field, updateRevokeStatus: true });
    },
    [remove, update]
  );

  return (
    <LayoutGrid breakPoints={{ xs: 3 }} columnSpacing={2} sx={{ width: '100%' }}>
      <Stack spacing={2}>
        <Typography variant={'h3'}>Bank Statements</Typography>

        <Typography color={'textSecondary'}>
          Setup multiple bank statement collection requests for an application
        </Typography>

        <Typography color={'textSecondary'}>
          Each request can contain up to 2 individuals or a single business entity.
        </Typography>
      </Stack>

      {recipient && (
        <LayoutGridItem breakPoints={{ xs: 9 }}>
          <Stack divider={<Divider />}>
            {fields.map(
              (field, index) =>
                !field.updateRevokeStatus && (
                  <BankStatementRow
                    key={index}
                    newRow={field}
                    onRemove={() => handleRemoveBankStatementField(index, field)}
                  />
                )
            )}
            <Table>
              <TableBody>
                <StyledTableRow noHover noCursor noBorderBottom>
                  <TableCell sx={{ width: '70%' }}>
                    <Controller
                      control={newRowControl}
                      name={`subjects`}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={`subjects`}
                          groupBy={(option) => option.type}
                          getOptionLabel={(option) => option.name}
                          slotProps={{ chip: { size: 'small' } }}
                          onChange={(_, data) => {
                            onChange(data ?? null);
                          }}
                          multiple
                          value={value ?? []}
                          isOptionEqualToValue={(option, value) => option.id === value.id}
                          options={entities ?? []}
                          renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                          getOptionDisabled={(option) =>
                            isBankStatementSubjectAvailable({ selectedOption: option, existingOptions: value })
                          }
                          renderGroup={(params) => (
                            <Box component={'li'} key={params.key}>
                              <ListSubheader>
                                {params.group === BankStatementsEnumsRequestType.Individual
                                  ? t(`bankStatements.entityType.${BankStatementsEnumsRequestType.Individual}`, {
                                      ns: 'clientPortal',
                                    })
                                  : t(`bankStatements.entityType.${BankStatementsEnumsRequestType.BusinessEntity}`, {
                                      ns: 'clientPortal',
                                    })}
                              </ListSubheader>
                              {params.children}
                            </Box>
                          )}
                        />
                      )}
                    />
                  </TableCell>
                  <TableCell sx={{ width: '20%' }}>
                    <Controller
                      control={newRowControl}
                      name={`statementPeriod`}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={`statementPeriod`}
                          disableClearable
                          onChange={(_, data) => {
                            onChange(data.value ?? null);
                          }}
                          value={BankStatementPeriodOptions.find((o) => o.value === value)}
                          isOptionEqualToValue={(option, value) => option.value === value.value}
                          options={BankStatementPeriodOptions}
                          renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                        />
                      )}
                    />
                  </TableCell>
                  <TableCell align={'right'} sx={{ width: '10%' }}>
                    <Button
                      variant={'light'}
                      startIcon={<Add />}
                      onClick={handleAddBankStatementRequest}
                      disabled={disableSubmit}
                    >
                      Request
                    </Button>
                  </TableCell>
                </StyledTableRow>
              </TableBody>
            </Table>
          </Stack>
        </LayoutGridItem>
      )}
    </LayoutGrid>
  );
};
