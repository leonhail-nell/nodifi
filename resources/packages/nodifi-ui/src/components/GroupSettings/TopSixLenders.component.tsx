import WarningAmber from '@mui/icons-material/WarningAmber';
import { Autocomplete, Box, Button, FormHelperText, Stack, TextField, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Control, Controller, useFormState } from 'react-hook-form';
import { TopSixLenderSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const TopSixLenders = ({
  control,
  lenders,
  handleSave,
  updatingTopSixIsLoading,
}: {
  control: Control<TopSixLenderSchemaType>;
  lenders: string[];
  handleSave: () => void;
  updatingTopSixIsLoading: boolean;
}) => {
  const { defaultValues, errors } = useFormState({ control });
  const showWarningMessage = useMemo(
    () => Object.values(defaultValues ?? {}).some((value) => value === ''),
    [defaultValues]
  );

  return (
    <LayoutGrid container columnSpacing={2}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
        <Stack spacing={1}>
          <Typography variant={'h4'}>Top Six Lenders</Typography>
          <Typography variant={'body1'} sx={{ color: (theme) => theme.palette.text.secondary }}>
            Set your top six lenders to be displayed on compliance documents.
          </Typography>
        </Stack>
      </LayoutGridItem>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
        <Stack spacing={1}>
          {showWarningMessage && (
            <Box>
              <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'} spacing={1}>
                <WarningAmber fontSize={'small'} color={'warning'} />
                <FormHelperText sx={(theme) => ({ color: theme.palette.warning.main })}>
                  Warning. Top six lenders are not set.
                </FormHelperText>
              </Stack>
            </Box>
          )}
          <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 6, lg: 4 }}>
            <FieldWrapper
              fieldId={'lenderOne'}
              label={'Lender 1'}
              error={!!errors?.lenderOne}
              errorMessage={errors?.lenderOne?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'lenderOne'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'lenderOne'}
                      freeSolo
                      onInputChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={lenders}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      filterSelectedOptions
                      handleHomeEndKeys
                      selectOnFocus
                    />
                  )}
                />
              )}
            />
            <FieldWrapper
              fieldId={'lenderTwo'}
              label={'Lender 2'}
              error={!!errors?.lenderTwo}
              errorMessage={errors?.lenderTwo?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'lenderTwo'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'lenderTwo'}
                      freeSolo
                      onInputChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={lenders}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      filterSelectedOptions
                      handleHomeEndKeys
                      selectOnFocus
                    />
                  )}
                />
              )}
            />
            <FieldWrapper
              fieldId={'lenderThree'}
              label={'Lender 3'}
              error={!!errors?.lenderThree}
              errorMessage={errors?.lenderThree?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'lenderThree'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'lenderThree'}
                      freeSolo
                      onInputChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={lenders}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      filterSelectedOptions
                      handleHomeEndKeys
                      selectOnFocus
                    />
                  )}
                />
              )}
            />
            <FieldWrapper
              fieldId={'lenderFour'}
              label={'Lender 4'}
              error={!!errors?.lenderFour}
              errorMessage={errors?.lenderFour?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'lenderFour'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'lenderFour'}
                      freeSolo
                      onInputChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={lenders}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      filterSelectedOptions
                      handleHomeEndKeys
                      selectOnFocus
                    />
                  )}
                />
              )}
            />
            <FieldWrapper
              fieldId={'lenderFive'}
              label={'Lender 5'}
              error={!!errors?.lenderFive}
              errorMessage={errors?.lenderFive?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'lenderFive'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'lenderFive'}
                      freeSolo
                      onInputChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={lenders}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      filterSelectedOptions
                      handleHomeEndKeys
                      selectOnFocus
                    />
                  )}
                />
              )}
            />
            <FieldWrapper
              fieldId={'lenderSix'}
              label={'Lender 6'}
              error={!!errors?.lenderSix}
              errorMessage={errors?.lenderSix?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'lenderSix'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'lender6'}
                      freeSolo
                      onInputChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={lenders}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      filterSelectedOptions
                      handleHomeEndKeys
                      selectOnFocus
                    />
                  )}
                />
              )}
            />
          </LayoutGrid>
          <Stack direction={'row'} justifyContent={'flex-end'}>
            <Button variant={'contained'} color={'primary'} onClick={handleSave} loading={updatingTopSixIsLoading}>
              Save Lenders
            </Button>
          </Stack>
        </Stack>
      </LayoutGridItem>
    </LayoutGrid>
  );
};
