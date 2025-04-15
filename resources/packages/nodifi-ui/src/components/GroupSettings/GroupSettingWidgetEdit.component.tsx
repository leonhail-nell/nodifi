import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Box, Button, ListItem, ListItemText, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { MAX_QUOTABLE_VALUE } from '../../constants';
import { GroupSettingWidgetEditSchemaType, groupSettingWidgetEditSchema } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { GroupSettingWidgetEditScript } from './GroupSettingWidgetEditScript.component';

interface GroupSettingWidgetEditProps {
  onSubmit: (data: GroupSettingWidgetEditSchemaType) => void;
  widgetScript?: string;
  widgetTargets: string[];
  accessibleUsers: App.Data.UserListData[];
  widgets: App.Data.Groups.GroupWidgetData;
  owner?: App.Data.UserData;
}

export const GroupSettingWidgetEdit = ({
  onSubmit,
  widgetScript,
  widgetTargets,
  accessibleUsers,
  widgets,
  owner,
}: GroupSettingWidgetEditProps) => {
  const methods = useForm<GroupSettingWidgetEditSchemaType>({
    resolver: zodResolver(groupSettingWidgetEditSchema),
    defaultValues: {
      originationFee: widgets?.originationFee ? widgets.originationFee.toString() : '',
      customerDiscountRate: widgets?.customerDiscountRate ? widgets.customerDiscountRate.toString() : '',
      target: widgets.target,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    setValue,
    watch,
    control,
    formState: { errors },
  } = methods;

  const target = watch('target');
  const ownerId = watch('owner');

  const defaultOwner = useMemo(() => (ownerId ? ownerId : owner?.id), [owner, ownerId]);

  const handleChangeOwner = useCallback(
    (value: string) => {
      setValue('owner', value);
      handleSubmit(onSubmit, (errors) => console.error('Form errors: ', errors))();
    },
    [setValue, handleSubmit, onSubmit]
  );

  return (
    <Stack spacing={3}>
      <FormProvider {...methods}>
        <Stack>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'target'}
                label={'Submission Target'}
                error={!!errors.target}
                errorMessage={errors.target?.message}
                renderField={(error) => (
                  <Autocomplete
                    getOptionLabel={(value) => value}
                    isOptionEqualToValue={(option, value) => option === value}
                    value={target ? target : widgets?.target}
                    onChange={(_, value) => {
                      setValue('target', value ?? undefined);
                    }}
                    options={widgetTargets}
                    renderInput={(params) => <TextField {...params} error={error} />}
                  />
                )}
              />
            </LayoutGridItem>
            <FieldWrapper
              fieldId={'originationFee'}
              label={'Origination Fee'}
              error={!!errors.originationFee}
              errorMessage={errors.originationFee?.message}
              renderField={(error) => (
                <CurrencyField
                  control={control}
                  name="originationFee"
                  error={error}
                  decimalScale={2}
                  maxValue={MAX_QUOTABLE_VALUE}
                />
              )}
            />
            <FieldWrapper
              fieldId={'customerDiscountRate'}
              label={'Customer Discount Rate'}
              error={!!errors.customerDiscountRate}
              errorMessage={errors.customerDiscountRate?.message}
              renderField={(error) => (
                <PercentageField control={control} name="customerDiscountRate" error={error} placeholder={'0.00'} />
              )}
            />
          </LayoutGrid>
          <Stack alignItems={'flex-end'} marginTop={1}>
            <Box>
              <Button
                variant={'contained'}
                color={'primary'}
                onClick={() => handleSubmit(onSubmit, (errors) => console.error('Form errors: ', errors))()}
              >
                Save Widget
              </Button>
            </Box>
          </Stack>
        </Stack>
        <Box>
          <Typography variant={'h6'}>Generate Widget Embed Code</Typography>
          <Typography color={'text.secondary'}>
            Select a user to generate the widget embed code. This code needs to be placed on a web page for the widget
            to load.
          </Typography>
        </Box>
        <Stack spacing={2}>
          <FieldWrapper
            fieldId={'owner'}
            label={'Select Owner'}
            error={!!errors.owner}
            errorMessage={errors.owner?.message}
            helpText={'This is the user widget submissions will be assigned to.'}
            renderField={(error) => (
              <Autocomplete
                getOptionLabel={(value) => value.name}
                isOptionEqualToValue={(option, value) => option.id === value.id}
                onChange={(_, value) => handleChangeOwner(value?.id)}
                value={accessibleUsers.find((user) => user.id === defaultOwner)}
                options={accessibleUsers}
                disableClearable
                renderInput={(params) => <TextField {...params} error={error} />}
                renderOption={(props, option) => (
                  <ListItem {...props} disablePadding>
                    <ListItemText
                      primary={option.name}
                      primaryTypographyProps={{
                        variant: 'body1',
                      }}
                      secondary={`${option.email}`}
                      secondaryTypographyProps={{
                        variant: 'small',
                      }}
                    />
                  </ListItem>
                )}
              />
            )}
          />
          {widgetScript && ownerId ? <GroupSettingWidgetEditScript widgetScript={widgetScript} /> : null}
        </Stack>
      </FormProvider>
    </Stack>
  );
};
