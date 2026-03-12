import {
  Alert,
  Button,
  Checkbox,
  Divider,
  FormControlLabel,
  List,
  ListItem,
  Stack,
  TextField,
  ToggleButton,
  Typography,
} from '@mui/material';
import {
  EquifaxEnumsConsentAndReport,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestReportMethod,
  EquifaxEnumsInterfaceScoreCard,
} from '@nodifi/types';
import { itemDoesNotExist } from '@nodifi/utils';
import { format } from 'date-fns';
import { startCase } from 'lodash';
import { useMemo } from 'react';
import { Control, Controller, UseFormRegister, useFormState, useWatch } from 'react-hook-form';
import {
  CheckboxField,
  EquifaxReportSelector,
  FieldWrapper,
  KeyValue,
  LayoutGrid,
  LayoutGridItem,
  Motion,
  ToggleButtonField,
} from '../../components';
import { DateFormat, EquifaxReportIconMap } from '../../constants';
import { EquifaxApplicationApplySchemaType } from '../../schemas';
import { EquifaxApplyPersonData, EquifaxReportMethodEnum } from '../../types';

interface EquifaxApplicationApplyFormProps {
  control: Control<EquifaxApplicationApplySchemaType>;
  handleProductSelection: (product: App.Equifax.Data.ProductData) => void;
  onClick?: () => void;
  isReportRunning?: boolean;
  personData: EquifaxApplyPersonData;
  productType: App.Equifax.Data.ProductData;
  otherProducts: App.Equifax.Data.ProductData[];
  register: UseFormRegister<EquifaxApplicationApplySchemaType>;
}

export const EquifaxApplicationApplyForm = ({
  control,
  handleProductSelection,
  onClick,
  isReportRunning,
  personData,
  productType,
  otherProducts,
  register,
}: EquifaxApplicationApplyFormProps) => {
  const [reportMethod, scorecardIds, permissionType] = useWatch({
    control,
    name: ['reportMethod', 'scorecardId', 'permissionType'],
  });

  const { errors, isValid } = useFormState<EquifaxApplicationApplySchemaType>({
    control,
  });

  const errorList = useMemo(() => {
    const errorKeys = Object.keys(errors).filter((key) =>
      itemDoesNotExist(['permissionType', 'scorecardId', 'creditFileConsent'], key)
    );

    if (errorKeys.length === 0) {
      return null;
    }

    return errorKeys.map((error) => startCase(error));
  }, [errors]);

  return (
    <Stack width={'100%'} spacing={2}>
      <Motion animate={true} type={'fade'}>
        <EquifaxReportSelector
          key={productType.title}
          icon={EquifaxReportIconMap[productType.title]}
          title={productType.title}
          description={productType.description}
          otherProducts={otherProducts}
          onClick={handleProductSelection}
        />
      </Motion>
      <LayoutGrid breakPoints={{ xs: 6 }} spacing={2}>
        <FieldWrapper
          fieldId={'reportMethod'}
          label={'Report Method'}
          error={!!errors?.reportMethod}
          errorMessage={errors?.reportMethod?.message}
          renderField={() => (
            <ToggleButtonField name={'reportMethod'} control={control}>
              {Object.values(EquifaxReportMethodEnum).map((option) => (
                <ToggleButton value={option} key={option} sx={{ textWrap: 'nowrap' }}>
                  {option}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />
      </LayoutGrid>
      {reportMethod === EquifaxEnumsFormRequestReportMethod.PersonalDetails && (
        <>
          <LayoutGrid breakPoints={{ xs: 12, sm: 3 }} spacing={2}>
            <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
              <KeyValue keyText={'Name'} valueText={personData.fullName} />
            </LayoutGridItem>
            <KeyValue keyText={'Gender'} valueText={personData.gender ?? '-'} />
            <KeyValue
              keyText={'Date of Birth'}
              valueText={personData.dateOfBirth ? format(personData.dateOfBirth, DateFormat.DAY_MONTH_YEAR) : '-'}
            />
            <LayoutGridItem breakPoints={{ xs: 12, md: 9 }}>
              <KeyValue keyText={'Address'} valueText={personData.currentAddress.fullAddress ?? '-'} />
            </LayoutGridItem>
            <KeyValue keyText={'Drivers Licence'} valueText={personData.driversLicenceNumber ?? '-'} />
            {personData.previousAddress && (
              <LayoutGridItem breakPoints={{ xs: 12, md: 9 }}>
                <KeyValue keyText={'Previous Address'} valueText={personData.previousAddress.fullAddress ?? '-'} />
              </LayoutGridItem>
            )}
          </LayoutGrid>
          {errorList && (
            <Alert severity={'warning'}>
              <Stack spacing={1}>
                <Typography variant={'body2'}>Missing Information</Typography>
                <List dense>
                  <Typography sx={{ fontWeight: 400, color: 'inherit' }}>
                    Please add the following details to the person prior to running this report.
                  </Typography>
                  {errorList.map((field) => (
                    <ListItem key={field} sx={{ fontWeight: 400 }}>
                      • {field}
                    </ListItem>
                  ))}
                </List>
              </Stack>
            </Alert>
          )}
        </>
      )}

      <LayoutGrid breakPoints={{ xs: 12 }} spacing={2}>
        {reportMethod === EquifaxEnumsFormRequestReportMethod.FileNumber && (
          <FieldWrapper
            fieldId={'fileNumber'}
            label={'Equifax File Number'}
            error={!!errors.fileNumber}
            errorMessage={errors.fileNumber?.message}
            renderField={(error) => <TextField {...register('fileNumber')} error={error} />}
          />
        )}

        {permissionType === EquifaxEnumsFormRequestPermissionType.Consumer && (
          <FieldWrapper
            fieldId={'scorecardId'}
            label={"Scorecard ID's"}
            fullWidth
            error={!!errors.scorecardId}
            errorMessage={errors.scorecardId?.message}
            renderField={() => (
              <>
                <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} paddingInline={1}>
                  {Object.values(EquifaxEnumsInterfaceScoreCard).map((scorecard) => (
                    <Controller
                      key={scorecard}
                      name={`scorecardId`}
                      control={control}
                      render={({ field: { onChange, ...field } }) => (
                        <FormControlLabel
                          label={scorecard}
                          control={
                            <Checkbox
                              {...field}
                              checked={scorecardIds?.includes(scorecard)}
                              value={scorecard}
                              onChange={(e, d) =>
                                onChange(
                                  d
                                    ? [...scorecardIds, e.currentTarget.value]
                                    : scorecardIds.filter((s) => s !== e.currentTarget.value)
                                )
                              }
                            />
                          }
                        />
                      )}
                    />
                  ))}
                </LayoutGrid>
                <Typography variant={'small'}>A maximum of 3 scorecards can be selected to run per report.</Typography>
              </>
            )}
          />
        )}

        <FieldWrapper
          fieldId={'creditFileConsent'}
          label={'Consent and Report Options'}
          fullWidth
          error={!!errors.creditFileConsent}
          errorMessage={errors.creditFileConsent?.message}
          renderField={() => (
            <Stack spacing={1} paddingInline={1}>
              <FormControlLabel
                label={EquifaxEnumsConsentAndReport.Default}
                control={<CheckboxField control={control} name={'creditFileConsent'} />}
              />

              <FormControlLabel
                label={EquifaxEnumsConsentAndReport.ConsumerCommercial}
                control={<CheckboxField control={control} name={'consumerCommercialConsent'} />}
              />
            </Stack>
          )}
        />

        <Divider />

        {onClick && (
          <Stack direction={'row'} justifyContent={'flex-end'}>
            <Button variant={'contained'} onClick={onClick} disabled={!isValid || isReportRunning}>
              Run Report
            </Button>
          </Stack>
        )}
      </LayoutGrid>
    </Stack>
  );
};
