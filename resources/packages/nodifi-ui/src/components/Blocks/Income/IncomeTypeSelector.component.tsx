import { NodifiEnumKindsIncome, TypeOfNodifiEnumKindsIncome } from '@nodifi/types';
import { AccordionSelector, AccordionSelectorItem } from '../../common/AccordionSelector/AccordionSelector.component';

type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsIncome>;
  parentKind: TypeOfNodifiEnumKindsIncome;
};

interface IIncomeTypeSelector {
  onSelected?: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}

export const incomeTypes: AccordionSelectorItem<TypeSelectorValue>[] = [
  {
    id: NodifiEnumKindsIncome.PAYGEmployment,
    label: 'PAYG Employment',
    value: {
      kind: NodifiEnumKindsIncome.PAYGEmployment,
      parentKind: NodifiEnumKindsIncome.Income,
    },
  },
  {
    id: NodifiEnumKindsIncome.SelfEmployed,
    label: 'Self Employed',
    value: {
      kind: NodifiEnumKindsIncome.SelfEmployed,
      parentKind: NodifiEnumKindsIncome.Income,
    },
  },
  {
    id: NodifiEnumKindsIncome.InvestmentIncome,
    label: 'Investment Income',
    value: {
      kind: NodifiEnumKindsIncome.InvestmentIncome,
      parentKind: NodifiEnumKindsIncome.Income,
    },
    children: [
      {
        id: NodifiEnumKindsIncome.Dividends,
        label: 'Dividends',
        value: {
          kind: NodifiEnumKindsIncome.Dividends,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.OtherInvestment,
        label: 'Other Investment',
        value: {
          kind: NodifiEnumKindsIncome.OtherInvestment,
          parentKind: NodifiEnumKindsIncome.OtherInvestment,
        },
      },
      {
        id: NodifiEnumKindsIncome.PrivatePension,
        label: 'Private Pension',
        value: {
          kind: NodifiEnumKindsIncome.PrivatePension,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.RentalIncome,
        label: 'Rental Income',
        value: {
          kind: NodifiEnumKindsIncome.RentalIncome,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.Superannuation,
        label: 'Superannuation',
        value: {
          kind: NodifiEnumKindsIncome.Superannuation,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
    ],
  },
  {
    id: NodifiEnumKindsIncome.Centrelink,
    label: 'Centrelink',
    value: {
      kind: NodifiEnumKindsIncome.Centrelink,
      parentKind: NodifiEnumKindsIncome.Centrelink,
    },
    children: [
      {
        id: NodifiEnumKindsIncome.AgePension,
        label: 'Age Pension',
        value: {
          kind: NodifiEnumKindsIncome.AgePension,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.CarerAllowance,
        label: 'Carer Allowance',
        value: {
          kind: NodifiEnumKindsIncome.CarerAllowance,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.ChildCareBenefit,
        label: 'Child Care Benefit',
        value: {
          kind: NodifiEnumKindsIncome.ChildCareBenefit,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.DefenceServicePension,
        label: 'Defence Service Pension',
        value: {
          kind: NodifiEnumKindsIncome.DefenceServicePension,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.DisabilitySupportPension,
        label: 'Disability Support Pension',
        value: {
          kind: NodifiEnumKindsIncome.DisabilitySupportPension,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.FamilyAllowance,
        label: 'Family Allowance',
        value: {
          kind: NodifiEnumKindsIncome.FamilyAllowance,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.FamilyTaxBenefit,
        label: 'Family Tax Benefit',
        value: {
          kind: NodifiEnumKindsIncome.FamilyTaxBenefit,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.Newstart,
        label: 'Newstart',
        value: {
          kind: NodifiEnumKindsIncome.Newstart,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.OtherBenefits,
        label: 'Other Benefits',
        value: {
          kind: NodifiEnumKindsIncome.OtherBenefits,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.ParentingPayments,
        label: 'Parenting Payments',
        value: {
          kind: NodifiEnumKindsIncome.ParentingPayments,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.WidowsAllowance,
        label: 'Widows Allowance',
        value: {
          kind: NodifiEnumKindsIncome.WidowsAllowance,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.YouthAllowance,
        label: 'Youth Allowance',
        value: {
          kind: NodifiEnumKindsIncome.YouthAllowance,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
    ],
  },
  {
    id: NodifiEnumKindsIncome.ChildSupport,
    label: 'Child Support',
    value: {
      kind: NodifiEnumKindsIncome.ChildSupport,
      parentKind: NodifiEnumKindsIncome.Income,
    },
  },
  {
    id: NodifiEnumKindsIncome.OtherIncome,
    label: 'Other Income',
    value: {
      kind: NodifiEnumKindsIncome.OtherIncome,
      parentKind: NodifiEnumKindsIncome.Income,
    },
    children: [
      {
        id: NodifiEnumKindsIncome.IncomeProtectionPayment,
        label: 'Income Protection Payment',
        value: {
          kind: NodifiEnumKindsIncome.IncomeProtectionPayment,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.OtherIncome,
        label: 'Other Income',
        value: {
          kind: NodifiEnumKindsIncome.OtherIncome,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
      {
        id: NodifiEnumKindsIncome.WorkersCompensation,
        label: 'Workers Compensation',
        value: {
          kind: NodifiEnumKindsIncome.WorkersCompensation,
          parentKind: NodifiEnumKindsIncome.Income,
        },
      },
    ],
  },
  {
    id: NodifiEnumKindsIncome.NoIncome,
    label: 'No Income',
    value: {
      kind: NodifiEnumKindsIncome.NoIncome,
      parentKind: NodifiEnumKindsIncome.Income,
    },
  },
];

export const IncomeTypeSelector = ({ onSelected }: IIncomeTypeSelector) => {
  return <AccordionSelector items={incomeTypes} onClick={onSelected} collapsed />;
};
