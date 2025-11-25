<template>
  <div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="card-title mb-4 text-center">
          Ping
        </h2>

        <div class="mb-3">
          <label class="form-label">
            UUID
          </label>
          <input
              type="text"
              v-model="uuid"
              class="form-control"
              placeholder="123e4567-e89b-12d3-a456-426614174000"
          />
        </div>

        <div class="mb-3">
          <label class="form-label">
            Battery Percent
          </label>
          <input
              type="number"
              v-model="batteryPercent"
              class="form-control"
              min="0"
              max="100"
              placeholder="50"
          />
        </div>

        <button
            class="btn btn-primary w-100"
            @click="sendPing"
        >
          Send
        </button>

        <div
            v-if="responseMessage"
            class="mt-4 alert alert-secondary"
        >
          <strong>
            Server response:
          </strong>
          <pre>
            {{ responseMessage }}
          </pre>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL
const uuid = ref<string>('')
const batteryPercent = ref<number | null>(null)
const responseMessage = ref<string | null>(null)

interface PingResponse {
  status: string
}

const sendPing = async (): Promise<void> => {
  responseMessage.value = null

  try {
    const res = await fetch(`${API_BASE_URL}/api/ping`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        uuid: uuid.value,
        battery_percent: batteryPercent.value
      })
    })

    const data: any = await res.json()

    if (!res.ok) {
      if (data.errors) {
        responseMessage.value = Object.values(data.errors).flat().join('; ')
      } else if (data.message) {
        responseMessage.value = data.message
      } else {
        responseMessage.value = 'Error'
      }
      return
    }

    responseMessage.value = JSON.stringify(data, null, 2)
  } catch (e: any) {
    responseMessage.value = 'Error: ' + e.message
  }
}
</script>
