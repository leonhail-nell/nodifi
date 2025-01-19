import { AutocompleteField, CurrencyField, FieldWrapper } from '@/components';

import { useAvailableBusinesses, useCommercialLenders } from '@/hooks';
import { EditScenarioEntitySchemaType } from '@/schemas';
import { EnumsCommercialLendingProduct } from '@/types/enums';
import { createId, formatCurrency, removeNonNumeric } from '@/utils';
import Add from '@mui/icons-material/Add';
import AddCircleOutlineOutlined from '@mui/icons-material/AddCircleOutlineOutlined';
import DeleteOutline from '@mui/icons-material/DeleteOutline';
import {
  Autocomplete,
  Box,
  Button,
  Divider,
  FilterOptionsState,
  IconButton,
  ListItem,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TableRow,
  TextField,
  Typography,
  createFilterOptions,
} from '@mui/material';
import currency from 'currency.js';
import { useCallback, useMemo, useState } from 'react';
import { Controller, useFieldArray, useFormContext, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';

type LenderOption = App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData & { created: boolean };

const filter = createFilterOptions<LenderOption>();

export const EditScenarioEntity = ({ isExisting = false }: { isExisting?: boolean }) => {
  const commercialLenders = useCommercialLenders();
  const { application, scenario } = useParams();
  const availableBusinesses = useAvailableBusinesses(application, scenario);
  const [addSecurity, setAddSecurity] = useState('');

  const {
    control,
    register,
    setValue,
    clearErrors,
    formState: { errors },
  } = useFormContext<EditScenarioEntitySchemaType>();

  const {
    fields: securities,
    append: appendSecurity,
    remove: removeSecurity,
  } = useFieldArray({
    control,
    name: 'securities',
  });

  const {
    fields: facilities,
    append: appendFacility,
    remove: removeFacility,
  } = useFieldArray({
    control,
    name: 'facilities',
  });

  const watchFacilities = useWatch({ control, name: 'facilities' });
  const watchSecurities = useWatch({ control, name: 'securities' });

  const getFacilityIdentifier = (index: number) => `F${index + 1}.`;

  const getSecurityIdentifier = (index: number) => `S${index + 1}`;

  const handleDeleteFacility = useCallback(
    (index: number) => {
      removeFacility(index);
    },
    [removeFacility]
  );

  const handleDeleteSecurity = useCallback(
    (index: number) => {
      watchFacilities.forEach((facility, facilityIndex) => {
        const securedByFiltered = facility.securedBy.filter((security) => security.key !== securities[index]?.key);

        setValue(`facilities.${facilityIndex}.securedBy`, securedByFiltered);
      });

      removeSecurity(index);
    },
    [watchFacilities, removeSecurity, setValue, securities]
  );

  const handleAppendSecurity = useCallback(
    (description: string) => {
      appendSecurity({ key: createId(), description });

      setAddSecurity('');
    },
    [appendSecurity]
  );

  const existingLoanTotal = watchFacilities.reduce(
    (acc, facility) => acc.add(removeNonNumeric(facility.existingLoan)),
    currency(0, { precision: 0 })
  );

  const existingRepaymentTotal = watchFacilities.reduce(
    (acc, facility) => acc.add(removeNonNumeric(facility.existingRepayment)),
    currency(0, { precision: 0 })
  );

  const proposedLoanTotal = watchFacilities.reduce(
    (acc, facility) => acc.add(removeNonNumeric(facility.proposedLoan)),
    currency(0, { precision: 0 })
  );

  const proposedRepaymentTotal = watchFacilities.reduce(
    (acc, facility) => acc.add(removeNonNumeric(facility.proposedRepayment)),
    currency(0, { precision: 0 })
  );

  const lenderFilter = useCallback((options: LenderOption[], params: FilterOptionsState<LenderOption>) => {
    const filtered = filter(options, params);

    const { inputValue } = params;

    const isExistingOption = options.some((option) => inputValue === option.value);

    if (inputValue !== '' && !isExistingOption) {
      filtered.push({
        created: true,
        value: inputValue,
        label: `Add: ${inputValue}`,
      });
    }

    return filtered;
  }, []);

  const handleGetOptionLabel = useCallback((option: LenderOption) => {
    if (option.created) {
      return option.value;
    }
    return option.label;
  }, []);

  const handleAppendFacility = useCallback(() => {
    appendFacility({
      key: createId(),
      product: null,
      lender: null,
      existingLoan: '',
      existingRepayment: '',
      proposedLoan: '',
      proposedRepayment: '',
      securedBy: [],
    });
  }, [appendFacility]);

  const lenderOptions = useMemo(
    () => commercialLenders?.data?.map((lender) => ({ ...lender, created: false })) || [],
    [commercialLenders?.data]
  );

  return (
    <Stack spacing={2}>
      {!isExisting && (
        <FieldWrapper
          fieldId={'businessId'}
          label={'Select Business'}
          error={!!errors.businessId}
          errorMessage={errors.businessId?.message}
          renderField={(error) => (
            <Autocomplete
              id={'businessId'}
              options={availableBusinesses.data ?? []}
              getOptionKey={(option) => option.id}
              getOptionLabel={(option) => option.name}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              onChange={(_, selected) => {
                setValue('businessId', selected?.id ?? '');

                if (selected?.id) {
                  clearErrors('businessId');
                }
              }}
              renderInput={(params) => <TextField {...params} error={error} />}
            />
          )}
        />
      )}

      <Typography>Add all existing and new borrowing facilities for the business.</Typography>

      <TableContainer>
        <Table id="edit-business-scenario" sx={{ minWidth: 1500 }}>
          <TableHead>
            <TableRow>
              <TableCell>Facility</TableCell>
              <TableCell align={'left'}>Product</TableCell>
              <TableCell align={'left'}>Lender</TableCell>
              <TableCell align={'right'}>Existing Loan</TableCell>
              <TableCell align={'right'}>Existing Repayment</TableCell>
              <TableCell align={'right'}>Proposed Loan</TableCell>
              <TableCell align={'right'}>Proposed Repayment</TableCell>
              <TableCell align={'left'}>Secured By</TableCell>
              <TableCell width={30}></TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {facilities.map((facility, index) => (
              <TableRow key={facility.id}>
                <TableCell>{getFacilityIdentifier(index)}</TableCell>
                <TableCell width={250}>
                  <Controller
                    control={control}
                    name={`facilities.${index}.product`}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={'product'}
                        onChange={(_, data) => {
                          onChange(data);
                        }}
                        value={value}
                        isOptionEqualToValue={(option, value) => option === value}
                        fullWidth
                        options={Object.values(EnumsCommercialLendingProduct).map((v) => v)}
                        getOptionLabel={(option) => option}
                        renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                </TableCell>
                <TableCell width={250}>
                  <Controller
                    control={control}
                    name={`facilities.${index}.lender`}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={'lender'}
                        fullWidth
                        selectOnFocus
                        clearOnBlur
                        filterSelectedOptions
                        openOnFocus={false}
                        filterOptions={lenderFilter}
                        value={value}
                        options={lenderOptions}
                        onChange={(_, newValue) => {
                          if (newValue && newValue.created) {
                            onChange({
                              ...newValue,
                              label: newValue.value,
                            });
                          } else {
                            onChange(newValue);
                          }
                        }}
                        getOptionLabel={handleGetOptionLabel}
                        renderOption={(props, option) => <ListItem {...props}>{option.label}</ListItem>}
                        renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                </TableCell>
                <TableCell width={180}>
                  <CurrencyField
                    fullWidth
                    name={`facilities.${index}.existingLoan`}
                    control={control}
                    decimalScale={0}
                    placeholder={'0'}
                  />
                </TableCell>
                <TableCell width={180}>
                  <CurrencyField
                    fullWidth
                    name={`facilities.${index}.existingRepayment`}
                    control={control}
                    decimalScale={0}
                    placeholder={'0'}
                  />
                </TableCell>
                <TableCell width={180}>
                  <CurrencyField
                    fullWidth
                    name={`facilities.${index}.proposedLoan`}
                    control={control}
                    decimalScale={0}
                    placeholder={'0'}
                  />
                </TableCell>
                <TableCell width={180}>
                  <CurrencyField
                    fullWidth
                    name={`facilities.${index}.proposedRepayment`}
                    control={control}
                    decimalScale={0}
                    placeholder={'0'}
                  />
                </TableCell>
                <TableCell width={250}>
                  <AutocompleteField
                    id={'securedBy'}
                    name={`facilities.${index}.securedBy`}
                    control={control}
                    fullWidth
                    filterSelectedOptions
                    openOnFocus={false}
                    multiple
                    options={watchSecurities.map((security) => {
                      return { id: security.key, ...security };
                    })}
                    getOptionLabel={(option) => {
                      if (typeof option === 'string') return option;
                      return getSecurityIdentifier(securities.findIndex((security) => security.key === option.key));
                    }}
                    isOptionEqualToValue={(option, value) => option.key === value.key}
                    renderTags={(value) =>
                      value
                        .map((option) =>
                          getSecurityIdentifier(securities.findIndex((security) => security.key === option.key))
                        )
                        .join(', ')
                    }
                  />
                </TableCell>
                <TableCell width={30} size={'small'}>
                  <IconButton size={'small'} onClick={() => handleDeleteFacility(index)}>
                    <DeleteOutline color="error" fontSize={'inherit'} />
                  </IconButton>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
          <TableFooter
            sx={{
              '& .MuiTableCell-root': {
                background: 'none !important',
                border: 'none !important',
              },
              '& .MuiTableRow-root': {
                '&:hover': {
                  background: 'none !important',
                  cursor: 'auto',
                },
              },
            }}
          >
            <TableRow>
              <TableCell>
                <Typography variant={'body2'}>Total</Typography>
              </TableCell>
              <TableCell></TableCell>
              <TableCell></TableCell>
              <TableCell align={'right'}>
                <Typography variant={'body2'}>{formatCurrency(existingLoanTotal, 0)}</Typography>
              </TableCell>
              <TableCell align={'right'}>
                <Typography variant={'body2'}>{formatCurrency(existingRepaymentTotal, 0)}</Typography>
              </TableCell>
              <TableCell align={'right'}>
                <Typography variant={'body2'}>{formatCurrency(proposedLoanTotal, 0)}</Typography>
              </TableCell>
              <TableCell align={'right'}>
                <Typography variant={'body2'}>{formatCurrency(proposedRepaymentTotal, 0)}</Typography>
              </TableCell>
              <TableCell colSpan={2} align={'right'}>
                <Button variant={'light'} startIcon={<Add />} onClick={() => handleAppendFacility()}>
                  Facility
                </Button>
              </TableCell>
            </TableRow>
          </TableFooter>
        </Table>
      </TableContainer>

      <Typography variant={'h6'}>Securities</Typography>

      <Box width={'100%'}>
        <Stack divider={<Divider />} spacing={1.5}>
          {securities.map((security, index) => (
            <Stack key={security.id} direction={'row'} spacing={1} width={'100%'}>
              <Stack justifyContent={'center'} alignItems={'left'} flexBasis={60}>
                <Typography marginLeft={1}>{getSecurityIdentifier(index)}.</Typography>
              </Stack>

              <TextField key={security.id} fullWidth multiline {...register(`securities.${index}.description`)} />

              <Stack flexBasis={50} justifyContent={'center'} alignItems={'center'}>
                <IconButton onClick={() => handleDeleteSecurity(index)}>
                  <DeleteOutline color="error" fontSize={'inherit'} />
                </IconButton>
              </Stack>
            </Stack>
          ))}

          <Stack spacing={1} direction={'row'} width={'100%'}>
            <Stack justifyContent={'center'} alignItems={'left'} flexBasis={60}></Stack>

            <TextField
              fullWidth
              placeholder="Add Security"
              multiline
              onChange={(v) => setAddSecurity(v.currentTarget.value)}
              value={addSecurity}
            />

            <Stack flexBasis={50} justifyContent={'center'} alignItems={'center'}>
              <IconButton onClick={() => handleAppendSecurity(addSecurity)}>
                <AddCircleOutlineOutlined color="success" fontSize={'inherit'} />
              </IconButton>
            </Stack>
          </Stack>
        </Stack>
      </Box>
    </Stack>
  );
};
