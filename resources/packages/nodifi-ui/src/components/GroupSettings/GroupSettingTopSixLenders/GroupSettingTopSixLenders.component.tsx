import { FieldWrapper } from '@/components';
import { GroupSettingTopSixLenderSchemaType, groupSettingTopSixLenderSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { CheckBox, CheckBoxOutlineBlank, WarningAmber } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import {
  Autocomplete,
  Box,
  Checkbox,
  FormHelperText,
  ListItem,
  ListItemIcon,
  ListItemText,
  Stack,
  TextField,
} from '@mui/material';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const GroupSettingTopSixLenders = ({
  lenders,
  defaultTopSixLenders,
  onSave,
}: {
  lenders: App.Data.LenderData[];
  defaultTopSixLenders: App.Data.LenderData[];
  onSave: (data: GroupSettingTopSixLenderSchemaType) => void;
}) => {
  const methods = useForm<GroupSettingTopSixLenderSchemaType>({
    resolver: zodResolver(groupSettingTopSixLenderSchema),
    defaultValues: {
      topSixLenders: defaultTopSixLenders,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    setValue,
    watch,
    clearErrors,
    formState: { errors },
  } = methods;

  const topSixLenders = watch('topSixLenders');

  const selectedTopSixLenders = useMemo(
    () => (topSixLenders ? topSixLenders : defaultTopSixLenders),
    [defaultTopSixLenders, topSixLenders]
  );

  const getOptionDisabled = useCallback(
    (value: App.Data.LenderData) => {
      if (topSixLenders.length && topSixLenders.length === 6) {
        return !topSixLenders.find((lender) => lender.id === value.id);
      }
      return false;
    },
    [topSixLenders]
  );

  useEffect(() => {
    if (topSixLenders.length === 6) {
      clearErrors();
    }
  }, [topSixLenders, clearErrors]);

  return (
    <Stack spacing={3}>
      <Box>
        {errors.topSixLenders ? (
          <Stack direction={'row'} gap={1} justifyContent={'flex-end'} alignItems={'center'} marginBottom={1}>
            <WarningAmber fontSize={'small'} color={'warning'} />
            <FormHelperText sx={(theme) => ({ color: theme.palette.warning.main })}>
              Warning. Top six lenders are not set.
            </FormHelperText>
          </Stack>
        ) : null}
        <FormProvider {...methods}>
          <FieldWrapper
            fieldId={'topSixLenders'}
            label={''}
            error={!!errors.topSixLenders}
            errorMessage={errors.topSixLenders?.message}
            renderField={(error) => (
              <Autocomplete
                fullWidth
                multiple
                options={lenders}
                disableCloseOnSelect
                isOptionEqualToValue={(option, value) => option.id === value.id}
                onChange={(_, value) => setValue('topSixLenders', value)}
                getOptionDisabled={getOptionDisabled}
                value={selectedTopSixLenders}
                getOptionLabel={(option) => option.name}
                ChipProps={{
                  size: 'small',
                }}
                renderOption={(props, option, { selected }) => (
                  <ListItem {...props} disablePadding>
                    <ListItemIcon>
                      <Checkbox
                        icon={<CheckBoxOutlineBlank fontSize={'small'} />}
                        checkedIcon={<CheckBox fontSize={'small'} />}
                        style={{ marginRight: 4 }}
                        checked={selected}
                      />
                    </ListItemIcon>
                    <ListItemText primary={option.name} />
                  </ListItem>
                )}
                renderInput={(params) => <TextField {...params} error={error} />}
              />
            )}
          />
        </FormProvider>
      </Box>
      <Stack direction={'row'} justifyContent={'flex-end'}>
        <LoadingButton variant={'contained'} color={'primary'} onClick={() => handleSubmit(onSave)()}>
          Save Lenders
        </LoadingButton>
      </Stack>
    </Stack>
  );
};
