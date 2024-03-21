import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData> {
  protected override definition() {
    return {
      label: faker.company.name(),
      value: faker.lorem.slug(),
    };
  }
}

export const CommercialLenderDataFactory = new Factory();
