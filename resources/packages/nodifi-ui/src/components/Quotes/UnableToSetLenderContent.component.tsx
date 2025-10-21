import { Stack, Typography } from '@mui/material';
import { TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { calculatorProductType } from '@nodifi/utils';
import { useMemo } from 'react';
import { CalculatorProductTypes } from '../../constants';
import { useApplicationType } from '../../hooks';

interface IUnableToSetLenderContentProps {
  productType: TypeOfEnumsApplicationsProductType;
}

export const UnableToSetLenderContent = ({ productType }: IUnableToSetLenderContentProps) => {
  const { isIndividualForBusiness, isIndividualNotForBusiness, isBusiness } = useApplicationType();

  const applicationType = useMemo(() => {
    if (isIndividualForBusiness) {
      return 'Individual, for business use';
    }
    if (isIndividualNotForBusiness) {
      return 'Individual, not for business use';
    }
    if (isBusiness) {
      return 'Business';
    }
    return 'Unknown';
  }, [isIndividualForBusiness, isIndividualNotForBusiness, isBusiness]);

  const errorFields: { productType: keyof typeof CalculatorProductTypes; applicationType: string } | null =
    useMemo(() => {
      if (calculatorProductType(productType) === CalculatorProductTypes.consumer && isBusiness) {
        return {
          productType: CalculatorProductTypes.commercial,
          applicationType: 'individual, not for business use.',
        };
      }

      if (calculatorProductType(productType) === CalculatorProductTypes.consumer && isIndividualForBusiness) {
        return {
          productType: CalculatorProductTypes.commercial,
          applicationType: 'not for business use.',
        };
      }

      if (calculatorProductType(productType) === CalculatorProductTypes.commercial && isIndividualNotForBusiness) {
        return {
          productType: CalculatorProductTypes.consumer,
          applicationType: 'for business use.',
        };
      }

      return null;
    }, [productType, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness]);

  return (
    <Stack spacing={2}>
      <Typography>
        <b>Application Type: </b>
        {applicationType}
      </Typography>
      <Typography>
        The application type does not support the selected product type. To proceed please switch the product type to a{' '}
        <b>{errorFields?.productType}</b> product or change the application type to{' '}
        <b>{errorFields?.applicationType}</b>
      </Typography>
    </Stack>
  );
};
