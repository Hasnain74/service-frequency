<script setup>
import {
    Card, CardHeader, CardTitle, CardContent
} from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Label } from '@/components/ui/label'
import { Checkbox } from '@/components/ui/checkbox'
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group'
import { FormField, FormItem, FormLabel, FormControl } from '@/components/ui/form'
import Swal from 'sweetalert2'
import 'sweetalert2/dist/sweetalert2.min.css'
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'

const form = ref({
    frequency: 'fortnightly',
    days: [],
    useTimeWindow: false,
    timeWindow: { start: '', end: '' },
    useExactTime: false,
    exactTime: ''
})

const jsonOutput = ref(null)

onMounted(async () => {
    const { data } = await axios.get('/frequency')
    if (Object.keys(data).length) {
        form.value = data
        jsonOutput.value = data
    }
})

const daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']

const frequencies = [
    { value: 'weekly', label: 'Weekly' },
    { value: 'fortnightly', label: 'Fortnightly' },
    { value: 'every_4_weeks', label: 'Every 4 weeks' },
    { value: 'none', label: 'None' },
    { value: 'custom', label: 'Custom' },
]

watch(() => form.value.frequency, (newVal) => {
    if (newVal !== 'custom') {
        form.value.days = []
        form.value.useTimeWindow = false
        form.value.timeWindow = { start: '', end: '' }
        form.value.useExactTime = false
        form.value.exactTime = ''
    }
})

function toggleDay(day, isChecked) {
    const index = form.value.days.indexOf(day)
    if (isChecked && index === -1) {
        form.value.days.push(day)
    } else if (!isChecked && index !== -1) {
        form.value.days.splice(index, 1)
    }
}

function capitalize(word) {
    return word.charAt(0).toUpperCase() + word.slice(1)
}

async function submitForm() {
    try {
        const response = await axios.post('/frequency', form.value)
        jsonOutput.value = response.data

        Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: 'Service frequency has been updated successfully.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
        })
    } catch (err) {
        console.error(err)
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: 'Something went wrong while saving.',
        })
    }
}
</script>

<template>
    <div class="min-h-screen bg-amber-200 flex items-start justify-center py-10 px-4">
        <div class="flex flex-col md:flex-row gap-6 w-full max-w-6xl">
            <!-- Left Card: Form -->
            <Card class="w-full md:w-1/2 shadow-xl border rounded-2xl bg-white">
                <CardHeader>
                    <CardTitle class="text-xl font-bold text-gray-800">Service Frequency</CardTitle>
                </CardHeader>

                <CardContent class="space-y-4">
                    <RadioGroup v-model="form.frequency" class="space-y-4">
                        <div v-for="option in frequencies" :key="option.value" class="flex items-center gap-2">
                            <RadioGroupItem :id="option.value" :value="option.value" />
                            <Label :for="option.value">{{ option.label }}</Label>
                        </div>
                    </RadioGroup>

                    <div v-if="form.frequency === 'custom'" class="mt-4 space-y-6 bg-gray-50 p-4 rounded-lg">
                        <!-- Days of week -->
                        <div>
                            <Label class="block mb-2">Choose Days:</Label>
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                <div v-for="day in daysOfWeek" :key="day" class="flex items-center gap-2">
                                    <FormField :key="day" :name="`day-${day}`">
                                        <FormItem class="flex items-center gap-2">
                                            <FormControl>
                                                <Checkbox
                                                    :model-value="form.days.includes(day)"
                                                    @update:model-value="(val) => toggleDay(day, val)"
                                                />
                                            </FormControl>
                                            <FormLabel :for="day">{{ capitalize(day) }}</FormLabel>
                                        </FormItem>
                                    </FormField>
                                </div>
                            </div>
                        </div>

                        <!-- Specify time window -->
                        <div class="space-y-2">
                            <FormField name="useTimeWindow">
                                <FormItem class="flex items-center gap-2">
                                    <FormControl>
                                        <Checkbox
                                            :model-value="form.useTimeWindow"
                                            @update:model-value="(val) => form.useTimeWindow = val"
                                        />
                                    </FormControl>
                                    <FormLabel for="timeWindow">Specify time window</FormLabel>
                                </FormItem>
                            </FormField>

                            <div v-if="form.useTimeWindow" class="grid grid-cols-2 gap-4">
                                <flat-pickr
                                    v-model="form.timeWindow.start"
                                    :config="{ enableTime: true, noCalendar: true, dateFormat: 'H:i' }"
                                    class="input"
                                    placeholder="Start time"
                                />
                                <flat-pickr
                                    v-model="form.timeWindow.end"
                                    :config="{ enableTime: true, noCalendar: true, dateFormat: 'H:i' }"
                                    class="input"
                                    placeholder="End time"
                                />
                            </div>
                        </div>

                        <!-- Set exact time -->
                        <div class="space-y-2 mt-4">
                            <FormField name="useExactTime">
                                <FormItem class="flex items-center gap-2">
                                    <FormControl>
                                        <Checkbox
                                            :model-value="form.useExactTime"
                                            @update:model-value="(val) => form.useExactTime = val"
                                        />
                                    </FormControl>
                                    <FormLabel for="exactTime">Set exact time</FormLabel>
                                </FormItem>
                            </FormField>

                            <div v-if="form.useExactTime">
                                <flat-pickr
                                    v-model="form.exactTime"
                                    :config="{ enableTime: true, noCalendar: true, dateFormat: 'H:i' }"
                                    class="input"
                                    placeholder="Exact time"
                                />
                            </div>
                        </div>
                    </div>

                    <Button class="w-full mt-4" @click="submitForm">Submit</Button>
                </CardContent>
            </Card>

            <!-- Right Card: JSON Output -->
            <Card class="w-full md:w-1/2 shadow-xl border rounded-2xl bg-white">
                <CardHeader>
                    <CardTitle class="text-xl font-bold text-gray-800">Saved JSON Output</CardTitle>
                </CardHeader>

                <CardContent>
                    <div v-if="jsonOutput" class="mt-2 bg-gray-100 rounded p-4 text-sm font-mono whitespace-pre-wrap">
                        {{ JSON.stringify(jsonOutput, null, 2) }}
                    </div>
                    <div v-else class="text-gray-500 text-sm italic">No data submitted yet.</div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>

<style scoped>
.input {
    @apply border w-full;
}
</style>
